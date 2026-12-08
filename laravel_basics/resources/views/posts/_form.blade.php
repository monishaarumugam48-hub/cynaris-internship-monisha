<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label for="title">Title * (5 to 150 characters, must be unique)</label>
    <input type="text" id="title" name="title" maxlength="150"
           value="{{ old('title', $post->title ?? '') }}">
    @error('title') <p class="field-error">{{ $message }}</p> @enderror

    <label for="author">Author *</label>
    <input type="text" id="author" name="author" maxlength="60"
           value="{{ old('author', $post->author ?? '') }}">
    @error('author') <p class="field-error">{{ $message }}</p> @enderror

    <label for="status">Status *</label>
    <select id="status" name="status">
        @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $post->status ?? 'draft') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('status') <p class="field-error">{{ $message }}</p> @enderror

    <label for="body">Body * (20 to 5000 characters)</label>
    <textarea id="body" name="body" rows="8" maxlength="5000">{{ old('body', $post->body ?? '') }}</textarea>
    @error('body') <p class="field-error">{{ $message }}</p> @enderror

    <button type="submit" class="btn">{{ $button }}</button>
</form>