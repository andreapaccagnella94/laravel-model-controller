@extends('layout.master')

@section('title', "Laravel-Model-Controller") {{-- sintassa contratta, conviene per semplici frasi --}}

@section('content')
    <div class="container">
        <div class="row">
             @foreach ($movies as $movie)
                <div class="col col-sm-12 col-md-4">
                    <div class="card min-h-screen border-primary" style="width: 20rem;">
                        <div class="mb-0">
                            <h1 class="text-xl font-bold mb-0">{{$movie["title"]}}</h1>
                            <p class="text-secondary mb-0">{{$movie["original_title"]}}</p>
                            <div class="span">
                                <i class="fas fa-bell text-muted">{{$movie["nationality"]}}</i> 
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                        <span class="text-sm">
                            <i class="fas fa-date is-full">{{$movie["date"]}}</i>
                        </span>
                        <small class="text-primary">
                            vote: {{$movie["vote"]}}
                        </small>
                        </div>   
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection