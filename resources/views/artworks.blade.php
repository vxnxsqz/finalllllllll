<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <link rel="stylesheet" type="text/css" href="{{asset('css/style.css')}}" > --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <div class="card-body shadow p-3 mb-5 bg-body-tertiary rounded">
            @if ($status == 'insert')
                <h1 class="text-bg-primary d-flex justify-content-center">Create Artwork</h1>
            @elseif ($status == 'edit')
                <h1 class="text-bg-warning d-flex justify-content-center">Edit Artwork</h1>
            @endif
            <form
                @if ($status == 'insert') 
                    action="{{ route('artworks.insert') }}" 
                @elseif ($status == 'edit')
                    action="{{ route('artworks.update', ['id' => $artwork->id]) }}" @endif
                method="post">
                @csrf
                <div class="mb-3">
                    <label for="" class="form-label"><b>Artwork Title</b></label>
                    @if ($status == 'insert')
                        <input type="text" name="title" id="box" class="form-control">
                    @elseif ($status == 'edit')
                        <input type="text" name="title" value="{{ $artwork->title }}" id="box"
                            class="form-control">
                    @endif
                </div>
                <div class="mb-3">
                    <label for="" class="form-label"><b>Artist Name</b></label>
                    <select name="artist_id" id="box" class="form-select">
                        <option value="">-- select artist --</option>
                        @foreach ($artists as $artist)
                            <option value="{{ $artist->id }}" @if ($status == 'edit' && $artist->id == $artwork->artist_id) selected @endif>
                                {{ $artist->artists_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label"><b>Exhibition Name</b></label>
                    <select name="exhibition_id" id="box" class="form-select">
                        <option value="">-- select exhibiton --</option>
                        @foreach ($exhibitions as $exhibition)
                            <option value="{{ $exhibition->id }}" @if ($status == 'edit' && $exhibition->id == $artwork->exhibition_id) selected @endif>
                                {{ $exhibition->exhibition_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    @if ($status == 'edit')
                        <div class="d-flex">
                            <a href="{{ route('artworks') }}"><button class="btn btn-secondary p-2">Back To Create  Form</button></a>
                            <button type="submit" class="btn btn-warning ms-auto p-2">Update</button>
                        </div>
                    @elseif ($status == 'insert')
                        <button type="submit" class="btn btn-primary">Create</button>
                    @endif

                </div>
            </form>
        </div>
    </div>


    <h1 id="table" class="d-flex justify-content-center">List of Artworks</h1>
    <div class="container">
        <div class="d-flex justify-content-center">
            <table class="table table-bordered ">
                <thead class="table-dark text-center">
                    <tr>
                        <th>NO.</th>
                        <th>Artwork Title</th>
                        <th>Artist Name</th>
                        <th>Exhibition Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($artworks as $artwork)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $artwork->title }}</td>
                            <td>{{ $artwork->artist->artists_name }}</td>
                            <td>{{ $artwork->exhibition->exhibition_name }}</td>
                            <td>
                                <a href="{{ route('artworks.edit', ['id' => $artwork->id]) }}"
                                    class="btn btn-primary btn-sm">
                                    Edit
                                </a>
                                <a href="{{ route('artworks.delete', ['id' => $artwork->id]) }}"><button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure {{ $artwork->title }}')">
                                        Delete
                                    </button></a>

                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</html>
