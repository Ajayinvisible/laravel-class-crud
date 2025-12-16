<form
    action=" @isset($content) {{ route('content.update', $content->id) }} @else {{ route('content.store') }} @endisset "
    method="POST">
    @csrf
    @isset($content)
        @method('PUT')
    @endisset
    <div>
        <label for="title">Title</label>
        <input type="text" name="title" id="title"
            @isset($content) value="{{ $content->title }}"  @endisset>

        @error('title')
            <small>
                {{ $message }}
            </small>
        @enderror

    </div>
    <div>
        <label for="description">Description</label>
        <textarea name="description" id="description" cols="30" rows="10"> @isset($content)
{{ $content->description }}
@endisset 
</textarea>
        @error('description')
            <small>
                {{ $message }}
            </small>
        @enderror
    </div>
    <button type="submit"> @isset($content)
            Update
        @else
            Add Record
        @endisset </button>
</form>
