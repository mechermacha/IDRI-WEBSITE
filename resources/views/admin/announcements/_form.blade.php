@csrf

@if (auth()->user()->role === 'super_admin')
    <div class="field">
        <label for="department_id">{{ __('idri.admin_scope') }}</label>
        <select id="department_id" name="department_id">
            <option value="">{{ __('idri.admin_company_wide') }}</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $announcement->department_id) === (string) $department->id)>{{ $department->tr('name') }}</option>
            @endforeach
        </select>
        @error('department_id')<div class="error">{{ $message }}</div>@enderror
    </div>
@else
    <p class="hint">{{ __('idri.admin_scope') }}: <strong>{{ $departments->first()?->tr('name') }}</strong></p>
@endif

<div class="field">
    <label for="title_en">{{ __('idri.admin_title_en') }}</label>
    <input id="title_en" type="text" name="title_en" value="{{ old('title_en', $announcement->title_en) }}" required maxlength="160">
    @error('title_en')<div class="error">{{ $message }}</div>@enderror
</div>
<div class="field">
    <label for="title_sw">{{ __('idri.admin_title_sw') }}</label>
    <input id="title_sw" type="text" name="title_sw" value="{{ old('title_sw', $announcement->title_sw) }}" maxlength="160">
    <span class="hint">{{ __('idri.admin_title_sw_hint') }}</span>
    @error('title_sw')<div class="error">{{ $message }}</div>@enderror
</div>
<div class="field">
    <label for="body_en">{{ __('idri.admin_body_en') }}</label>
    <textarea id="body_en" name="body_en" rows="5" required maxlength="5000">{{ old('body_en', $announcement->body_en) }}</textarea>
    @error('body_en')<div class="error">{{ $message }}</div>@enderror
</div>
<div class="field">
    <label for="body_sw">{{ __('idri.admin_body_sw') }}</label>
    <textarea id="body_sw" name="body_sw" rows="5" maxlength="5000">{{ old('body_sw', $announcement->body_sw) }}</textarea>
    @error('body_sw')<div class="error">{{ $message }}</div>@enderror
</div>

<div class="field">
    <label for="status">{{ __('idri.admin_status') }}</label>
    <select id="status" name="status">
        @foreach (\App\Models\Announcement::STATUSES as $status)
            <option value="{{ $status }}" @selected(old('status', $announcement->status) === $status)>{{ __('idri.admin_status_' . $status) }}</option>
        @endforeach
    </select>
    @error('status')<div class="error">{{ $message }}</div>@enderror
</div>

<div class="field">
    <label for="published_at">{{ __('idri.admin_start') }}</label>
    <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}">
    @error('published_at')<div class="error">{{ $message }}</div>@enderror
</div>
<div class="field">
    <label for="expires_at">{{ __('idri.admin_end') }}</label>
    <input id="expires_at" type="datetime-local" name="expires_at" value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d\TH:i')) }}">
    <span class="hint">{{ __('idri.admin_date_hint') }}</span>
    @error('expires_at')<div class="error">{{ $message }}</div>@enderror
</div>

<label class="check">
    <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement->is_pinned))>
    {{ __('idri.admin_pin') }}
</label>

<div class="actions">
    <button class="btn" type="submit">{{ __('idri.admin_save') }}</button>
    <a class="btn btn-ghost" style="color:var(--ink)" href="{{ route('admin.announcements.index') }}">{{ __('idri.admin_cancel') }}</a>
</div>
