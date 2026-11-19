<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class CrudController extends Controller
{
    protected string $modelClass;
    protected string $permission = 'manage.content';
    protected string $route = 'admin.destinations';
    protected string $title = 'Records';
    protected string $view = 'admin.crud';
    protected array $rules = [];
    protected array $columns = ['id' => 'ID', 'name' => 'Name'];
    protected array $filters = [];
    protected array $with = [];
    protected array $fileFields = [];
    protected array $virtualFields = [];
    protected array $fieldLabels = [];
    protected bool $allowDelete = true;
    protected string $orderBy = 'id';
    protected string $orderDirection = 'desc';
    protected array $extraActions = [];

    protected function authorizeAny(): void
    {
        abort_unless(auth()->check() && auth()->user()->can($this->permission), 403, __('messages.forbidden'));
    }

    protected function query()
    {
        $query = ($this->modelClass)::query();

        if ($this->with) {
            $query->with($this->with);
        }

        foreach ($this->filters as $field => $options) {
            if (request()->filled($field)) {
                $query->where($field, request($field));
            }
        }

        if (request()->filled('q') && ! empty($this->searchable)) {
            $search = '%'.request('q').'%';
            $query->where(function ($q) use ($search) {
                foreach ($this->searchable as $i => $field) {
                    $i === 0 ? $q->where($field, 'like', $search) : $q->orWhere($field, 'like', $search);
                }
            });
        }

        return $query->orderBy($this->orderBy, $this->orderDirection);
    }

    protected array $searchable = [];

    public function index()
    {
        $this->authorizeAny();

        return view($this->view.'.index', [
            'records' => $this->query()->paginate(config('madar.pagination')),
            'columns' => $this->columns,
            'filters' => $this->filters,
            'title' => __($this->title),
            'route' => $this->route,
            'allowDelete' => $this->allowDelete,
            'extraActions' => $this->extraActions,
        ]);
    }

    public function create()
    {
        $this->authorizeAny();

        return view($this->view.'.form', [
            'record' => null,
            'rules' => $this->rules,
            'title' => __('messages.create_new'),
            'route' => $this->route,
            'fields' => $this->formFields(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAny();
        $data = $this->validated($request);

        try {
            $record = ($this->modelClass)::create($data);
            $this->afterSave($record, $data, true);
            madar_audit('admin.created', $record, null, $record->toArray(), 'Created via '.$this->route);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', __('messages.save_failed'));
        }

        return redirect()->route($this->route.'.edit', $record)->with('success', __('messages.saved'));
    }

    public function edit($id)
    {
        $this->authorizeAny();
        $record = ($this->modelClass)::findOrFail($id);

        return view($this->view.'.form', [
            'record' => $record,
            'rules' => $this->rules,
            'title' => __('messages.edit'),
            'route' => $this->route,
            'fields' => $this->formFields(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAny();
        $record = ($this->modelClass)::findOrFail($id);
        $data = $this->validated($request, $record->id);
        $before = $record->toArray();

        try {
            $record->update($data);
            $this->afterSave($record, $data, false);
            madar_audit('admin.updated', $record, $before, $record->refresh()->toArray(), 'Updated via '.$this->route);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', __('messages.save_failed'));
        }

        return redirect()->route($this->route.'.edit', $record)->with('success', __('messages.saved'));
    }

    public function destroy($id)
    {
        $this->authorizeAny();

        if (! $this->allowDelete) {
            abort(403);
        }

        $record = ($this->modelClass)::findOrFail($id);
        $before = $record->toArray();

        if (method_exists($record, 'bookings') && $record->bookings()->exists()) {
            return back()->with('error', __('messages.cannot_delete_with_bookings'));
        }

        try {
            $record->delete();
            madar_audit('admin.deleted', $record, $before, null, 'Deleted via '.$this->route);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', __('messages.delete_failed'));
        }

        return redirect()->route($this->route.'.index')->with('success', __('messages.deleted'));
    }

    protected function validated(Request $request, ?int $recordId = null): array
    {
        $rules = $this->rules;

        if ($recordId) {
            foreach ($rules as $field => $rule) {
                $rules[$field] = preg_replace('/unique:([^,]+),([^|,]+)/', 'unique:$1,$2,'.$recordId, $rule);
            }
        }

        if (! $request->isMethod('post')) {
            foreach ($rules as $field => $rule) {
                if (is_string($rule) && str_contains($rule, 'required')) {
                    $rules[$field] = str_replace('required', 'sometimes', $rule);
                }
            }
        }

        $data = $request->validate($rules, [], $this->attributeLabels());

        foreach ($this->virtualFields as $field) {
            unset($data[$field]);
        }

        foreach ($this->fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $data[$field] = $file->store('uploads/'.Str::slug($field), 'public');
            } else {
                unset($data[$field]);
            }
        }

        return array_filter($data, fn ($value) => $value !== '' || $value === 0 || $value === '0');
    }

    protected function attributeLabels(): array
    {
        return [];
    }

    protected function formFields(): array
    {
        $fields = [];
        foreach ($this->rules as $name => $rule) {
            $rule = is_string($rule) ? $rule : implode('|', array_map('strval', $rule));
            $type = in_array($name, $this->fileFields, true) ? 'file'
                : (str_contains($rule, 'integer') || str_contains($rule, 'numeric') ? 'number'
                : (str_contains($rule, 'boolean') ? 'checkbox'
                : (str_contains($rule, 'date') ? 'date'
                : (str_contains($rule, 'in:') ? 'select'
                : (str_contains($rule, 'longText|text') ? 'textarea' : 'text')))));

            $options = [];
            if (str_contains($rule, 'in:')) {
                preg_match('/in:([^|]+)/', $rule, $matches);
                $options = explode(',', $matches[1] ?? '');
            }

            $fields[$name] = [
                'label' => $this->fieldLabels[$name] ?? str_replace('_', ' ', ucfirst($name)),
                'type' => $type,
                'options' => $options,
                'required' => str_contains($rule, 'required'),
            ];
        }

        return $fields;
    }

    protected function afterSave($record, array $data, bool $created): void {}
}
