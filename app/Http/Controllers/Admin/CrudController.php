<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Satu controller CRUD untuk semua modul admin.
 * Definisi modul (kolom, field, role) ada di config/admin.php.
 */
class CrudController extends Controller
{
    private function cfg(Request $r, string $resource): array
    {
        $cfg = config("admin.$resource");
        abort_unless($cfg, 404);
        abort_unless(in_array($r->user()->role, $cfg['roles'], true), 403);

        return $cfg;
    }

    public function index(Request $r, string $resource)
    {
        $cfg = $this->cfg($r, $resource);
        $q = $cfg['model']::query()->with($cfg['with'] ?? [])->latest('id');

        if ($s = $r->query('q')) {
            $q->where(array_key_first($cfg['columns']), 'like', "%$s%");
        }

        return view('admin.crud.index', [
            'resource' => $resource, 'cfg' => $cfg, 'items' => $q->paginate(15)->withQueryString(),
        ]);
    }

    public function create(Request $r, string $resource)
    {
        $cfg = $this->cfg($r, $resource);
        abort_if($cfg['no_create'] ?? false, 404);

        return view('admin.crud.form', ['resource' => $resource, 'cfg' => $cfg, 'item' => new $cfg['model']]);
    }

    public function edit(Request $r, string $resource, int $id)
    {
        $cfg = $this->cfg($r, $resource);

        return view('admin.crud.form', ['resource' => $resource, 'cfg' => $cfg, 'item' => $cfg['model']::findOrFail($id)]);
    }

    public function store(Request $r, string $resource)
    {
        return $this->save($r, $resource);
    }

    public function update(Request $r, string $resource, int $id)
    {
        $cfg = $this->cfg($r, $resource);

        return $this->save($r, $resource, $cfg['model']::findOrFail($id));
    }

    private function save(Request $r, string $resource, $model = null)
    {
        $cfg = $this->cfg($r, $resource);
        $creating = $model === null;
        abort_if($creating && ($cfg['no_create'] ?? false), 404);

        $rules = [];
        foreach ($cfg['fields'] as $name => $f) {
            $rule = str_replace('{id}', $model?->id ?? 'NULL', $f['rules'] ?? 'nullable');
            if (!$creating && in_array($f['type'] ?? '', ['image', 'password'], true)) {
                $rule = str_replace('required', 'nullable', $rule);
            }
            $rules[$name] = $rule;
        }
        $data = $r->validate($rules);
        $model ??= new $cfg['model'];

        foreach ($cfg['fields'] as $name => $f) {
            switch ($f['type'] ?? 'text') {
                case 'image':
                    if ($r->hasFile($name)) {
                        if ($model->$name) Storage::disk('public')->delete($model->$name);
                        $data[$name] = ImageService::store($r->file($name), $resource);
                    } else {
                        unset($data[$name]);
                    }
                    break;
                case 'password':
                    if (!empty($data[$name])) $data[$name] = Hash::make($data[$name]);
                    else unset($data[$name]);
                    break;
                case 'checkbox':
                    $data[$name] = $r->boolean($name);
                    break;
            }
        }

        if ($from = $cfg['slug_from'] ?? null) {
            if ($creating || $model->$from !== $data[$from]) {
                $data['slug'] = $this->slug($cfg['model'], $data[$from], $model->id);
            }
        }

        $model->forceFill($data)->save();

        $label = $model->{array_key_first($cfg['columns'])};
        ActivityLog::create([
            'user_id' => $r->user()->id,
            'action' => $creating ? 'create' : 'update',
            'description' => ($creating ? 'Menambah ' : 'Mengubah ') . $cfg['title'] . ': ' . Str::limit((string) $label, 60),
        ]);

        return redirect()->route('admin.crud.index', $resource)->with('success', $cfg['title'] . ' berhasil disimpan.');
    }

    public function destroy(Request $r, string $resource, int $id)
    {
        $cfg = $this->cfg($r, $resource);
        abort_if($r->user()->role === 'editor', 403, 'Editor tidak dapat menghapus data.');

        $model = $cfg['model']::findOrFail($id);
        if ($resource === 'users' && $model->id === $r->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        foreach ($cfg['fields'] as $name => $f) {
            if (($f['type'] ?? '') === 'image' && $model->$name) {
                Storage::disk('public')->delete($model->$name);
            }
        }
        $label = $model->{array_key_first($cfg['columns'])};
        $model->delete();

        ActivityLog::create(['user_id' => $r->user()->id, 'action' => 'delete',
            'description' => 'Menghapus ' . $cfg['title'] . ': ' . Str::limit((string) $label, 60)]);

        return back()->with('success', $cfg['title'] . ' dihapus.');
    }

    private function slug(string $model, string $text, $ignore = null): string
    {
        $base = Str::slug($text) ?: Str::lower(Str::random(6));
        $slug = $base;
        $i = 2;
        while ($model::where('slug', $slug)->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
