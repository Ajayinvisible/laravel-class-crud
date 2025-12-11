<form
    action=" @isset($post) {{ route('post.update', $post->id) }} @else {{ route('post.store') }} @endisset "
    method="POST">
    @csrf
    @isset($post)
        @method('PUT')
    @endisset
    <div>
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="{{ $post->title }}">

        @error('title')
            <small>
                {{ $message }}
            </small>
        @enderror

    </div>
    <div>
        <label for="meta_description">Meta Description</label>
        <textarea name="meta_description" id="meta_description" cols="30" rows="10">{{ $post->meta_description }}</textarea>
        @error('meta_description')
            <small>
                {{ $message }}
            </small>
        @enderror
    </div>
    <div>
        <label for="description">Description</label>
        <textarea name="description" id="description" cols="30" rows="10">{{ $post->description }}</textarea>
        @error('description')
            <small>
                {{ $message }}
            </small>
        @enderror
    </div>
    <button type="submit"> @isset($post)
            Update
        @else
            Add Record
        @endisset </button>
</form>
