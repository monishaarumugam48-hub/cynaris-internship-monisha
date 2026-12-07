<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label for="category_id">Category *</label>
    <select id="category_id" name="category_id">
        <option value="">-- Choose --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected((string) old('category_id', $article->category_id ?? '') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <p class="field-error">{{ $message }}</p> @enderror

    <label for="title">Title *</label>
    <input type="text" id="title" name="title" maxlength="120"
           value="{{ old('title', $article->title ?? '') }}">
    @error('title') <p class="field-error">{{ $message }}</p> @enderror

    <label for="author">Author *</label>
    <input type="text" id="author" name="author" maxlength="50"
           value="{{ old('author', $article->author ?? '') }}">
    @error('author') <p class="field-error">{{ $message }}</p> @enderror

    <label for="status">Status *</label>
    <select id="status" name="status">
        @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $article->status ?? 'draft') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('status') <p class="field-error">{{ $message }}</p> @enderror

    <label for="body">Body * (10 to 2000 characters)</label>
    <textarea id="body" name="body" rows="6" maxlength="2000">{{ old('body', $article->body ?? '') }}</textarea>
    @error('body') <p class="field-error">{{ $message }}</p> @enderror

    <button type="submit" class="btn">{{ $button }}</button>
</form>