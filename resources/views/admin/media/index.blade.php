@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.media.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.media.title')" />

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="card-pad lg:col-span-1">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.media.upload') }}</h2>
            <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <x-field name="file" type="file" :label="__('messages.admin.media.file')" :accept="'image/*,.pdf'" required />
                <x-field name="visibility" type="select" :label="__('messages.admin.media.visibility')" :value="old('visibility', 'public')" :options="[
                    'public' => __('messages.admin.media.public'), 'private' => __('messages.admin.media.private'),
                ]" required />
                <x-field name="alt_text" :label="__('messages.admin.media.alt_en')" :value="old('alt_text')" />
                <x-field name="alt_text_ar" :label="__('messages.admin.media.alt_ar')" :value="old('alt_text_ar')" />
                <div>
                    <x-field name="folder" :label="__('messages.admin.media.folder')" :value="old('folder')" :placeholder="__('messages.admin.media.folder_placeholder')" />
                    @if (($folders ?? collect())->isNotEmpty())
                        <datalist id="media-folders">
                            @foreach ($folders as $folder)
                                <option value="{{ $folder }}"></option>
                            @endforeach
                        </datalist>
                    @endif
                </div>
                <button class="btn-primary" type="submit">{{ __('messages.common.upload') }}</button>
            </form>
        </section>

        <section class="card-pad lg:col-span-2">
            <form method="GET" action="{{ route('admin.media.index') }}" class="grid gap-4 sm:grid-cols-3">
                <x-field name="q" :label="__('messages.common.search')" :value="data_get($filters, 'q')" />
                <x-field name="visibility" type="select" :label="__('messages.admin.media.visibility')" :value="data_get($filters, 'visibility')" :options="[
                    'public' => __('messages.admin.media.public'), 'private' => __('messages.admin.media.private'),
                ]" />
                <div class="flex items-end gap-2">
                    <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
                    <a class="btn-ghost btn-sm" href="{{ route('admin.media.index') }}">{{ __('messages.common.clear_filters') }}</a>
                </div>
            </form>

            @if ($media->isEmpty())
                <div class="mt-6"><x-empty-state :message="__('messages.common.no_data')" /></div>
            @else
                <div class="table-wrap mt-6">
                    <table class="table-madar">
                        <thead>
                            <tr>
                                <th>{{ __('messages.admin.media.file') }}</th>
                                <th>{{ __('messages.admin.media.visibility') }}</th>
                                <th>{{ __('messages.common.date') }}</th>
                                <th class="text-end">{{ __('messages.common.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($media as $medium)
                                @php $url = madar_media_url($medium); @endphp
                                <tr>
                                    <td class="max-w-xs truncate font-mono text-xs text-primary" dir="ltr" title="{{ $medium->path }}">{{ $medium->path }}</td>
                                    <td>
                                        @if ($medium->visibility === 'private')
                                            <span class="pill-warning">{{ __('messages.admin.media.private') }}</span>
                                        @else
                                            <span class="pill-success">{{ __('messages.admin.media.public') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ madar_date_label($medium->created_at) }}</td>
                                    <td class="text-end">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            @if ($medium->visibility === 'private')
                                                <a class="btn-ghost btn-sm" href="{{ route('admin.media.download', $medium) }}">{{ __('messages.common.open') }}</a>
                                            @elseif ($url)
                                                <a class="btn-ghost btn-sm" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ __('messages.common.open') }}</a>
                                            @endif
                                            <x-confirm-modal :id="'delete-media-'.$medium->id"
                                                             :title="__('messages.common.delete')"
                                                             :message="__('messages.admin.media.delete_confirm')"
                                                             :action="route('admin.media.destroy', $medium)"
                                                             :method="'DELETE'"
                                                             :label="__('messages.common.delete')"
                                                             :confirmLabel="__('messages.common.delete')"
                                                             class="btn-quiet btn-sm" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <x-pagination :paginator="$media" />
            @endif
        </section>
    </div>
@endsection
