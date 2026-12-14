<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label for="title">Job title *</label>
    <input type="text" id="title" name="title" maxlength="120" value="{{ old('title', $job->title ?? '') }}">
    @error('title') <p class="field-error">{{ $message }}</p> @enderror

    <label for="company">Company *</label>
    <input type="text" id="company" name="company" maxlength="80" value="{{ old('company', $job->company ?? '') }}">
    @error('company') <p class="field-error">{{ $message }}</p> @enderror

    <label for="location">Location *</label>
    <input type="text" id="location" name="location" maxlength="80" value="{{ old('location', $job->location ?? '') }}">
    @error('location') <p class="field-error">{{ $message }}</p> @enderror

    <label for="type">Type *</label>
    <select id="type" name="type">
        @foreach (\App\Models\JobListing::TYPES as $type)
            <option value="{{ $type }}" @selected(old('type', $job->type ?? 'full-time') === $type)>{{ ucfirst($type) }}</option>
        @endforeach
    </select>
    @error('type') <p class="field-error">{{ $message }}</p> @enderror

    <label for="salary_range">Salary range (optional, e.g. 4-6 LPA)</label>
    <input type="text" id="salary_range" name="salary_range" maxlength="40" value="{{ old('salary_range', $job->salary_range ?? '') }}">
    @error('salary_range') <p class="field-error">{{ $message }}</p> @enderror

    <label for="status">Status *</label>
    <select id="status" name="status">
        @foreach (['open' => 'Open', 'closed' => 'Closed'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $job->status ?? 'open') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('status') <p class="field-error">{{ $message }}</p> @enderror

    <label for="description">Description * (30 to 5000 characters)</label>
    <textarea id="description" name="description" rows="8" maxlength="5000">{{ old('description', $job->description ?? '') }}</textarea>
    @error('description') <p class="field-error">{{ $message }}</p> @enderror

    <button type="submit" class="btn">{{ $button }}</button>
</form>