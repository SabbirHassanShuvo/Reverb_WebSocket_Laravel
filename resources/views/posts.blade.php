@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                @if (!auth()->user()->is_admin)
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Create Post</h4>
                        </div>
                        <div class="card-body">
                            <div id="notification"></div>
                            <!-- Post Form -->
                            <form method="POST" action="{{ route('posts.store') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title:</label>
                                    <input type="text" name="title" id="title" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="body" class="form-label">Body:</label>
                                    <textarea name="body" id="body" class="form-control" rows="4" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-success">Submit</button>
                            </form>
                        </div>
                    </div>
                @endif
                <!-- Posts Table -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Posts List</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Body</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($posts as $post)
                                    <tr>
                                        <td>{{ $post->id }}</td>
                                        <td>{{ $post->title }}</td>
                                        <td>{{ $post->body }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No posts available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('script')
    @if (auth()->user()->is_admin)
        <script type="module">
            window.Echo.channel('posts')
                .listen('.post.created', (e) => {
                    console.log(e.post);

                    var dl = document.getElementById('notification');
                    dl.insertAdjacentHTML('beforeend', `<div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>New Post Created!</strong> Title: ${e.post.title}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `);
                });
        </script>
    @endif
@endsection
