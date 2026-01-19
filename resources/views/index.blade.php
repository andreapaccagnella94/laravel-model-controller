@extends('layout.master')

@section('title', "Laravel-Model-Controller") {{-- sintassa contratta, conviene per semplici frasi --}}

@section('content')
    <div class="container">
        <div class="row g-4">
             @foreach ($movies as $movie)
                <div class="col col-sm-12 col-md-6 col-lg-4">
                    <div class="card min-h-screen border-primary h-100" {{-- style="width: 20rem;" --}}>
                            <div class="card-body">
                                <div class="mb-0">
                                    <h1 class="text-xl font-bold mb-0">{{$movie["title"]}}</h1>
                                    <p class="text-secondary mb-0">{{$movie["original_title"]}}</p>
                                    <div class="span">
                                        <i class="fas fa-bell text-muted">{{$movie["nationality"]}}</i> 
                                    </div>
                                </div>
                                 <div class="flex justify-between items-center mb-0">
                                    <span class="text-sm">
                                        <i class="fas fa-date is-full">{{$movie["date"]}}</i>
                                    </span>
                                </div>
                            </div> 
                               
                            <div class="card-footer">
                                <small class="text-primary">
                                    {{-- @dd(floor($movie->vote)); --}}
                                    @for ($i = 0; $i < 10; $i++)
                                        @if ($i < floor($movie->vote))
                                            <i class="bi bi-star-fill"></i>
                                        @elseif ($i < ceil($movie->vote))    
                                            <i class="bi bi-star-half"></i>       
                                        @else 
                                            <i class="bi bi-star"></i>         
                                        @endif
                                    @endfor
                                    ({{$movie["vote"]}})
                                </small>
                            </div>
                          
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection