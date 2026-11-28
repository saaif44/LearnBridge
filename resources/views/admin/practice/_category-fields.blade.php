<div class="field"><label>Name</label><input class="input" name="name" value="{{ old('name', $category->name) }}" required></div>
<div class="row-2">
    <div class="field"><label>Language</label><select class="input" name="language">
        @foreach(['bn' => 'Bangla', 'en' => 'English', 'mixed' => 'Mixed'] as $k => $v)<option value="{{ $k }}" @selected(old('language', $category->language) === $k)>{{ $v }}</option>@endforeach
    </select></div>
    <div class="field"><label>Badge <span class="muted">(1–3 chars)</span></label><input class="input" name="badge" maxlength="10" value="{{ old('badge', $category->badge) }}" placeholder="অ"></div>
</div>
<div class="field"><label>Short description</label><input class="input" name="description" value="{{ old('description', $category->description) }}"></div>
<div class="field"><label>Display order</label><input class="input" type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}"></div>
