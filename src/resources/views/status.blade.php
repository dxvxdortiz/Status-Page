@extends('layouts.app')

@section('title', 'DXVXD Status')

@section('content')

<div class="container">

    <section class="overall-status">

        <div class="status-icon">
            ●
        </div>

        <div>
            <h2>All Systems Operational</h2>

            <p>
                All services are operating normally.
            </p>
        </div>

    </section>


    <section class="services">

        <h2>Services</h2>

        @foreach ($services as $service)

            <article class="service">

                <div>
                    <h3>{{ $service->name }}</h3>

                    <p>
                        {{ $service->description }}
                    </p>
                </div>

                <div class="service-status">
                    ● Operational
                </div>

            </article>

        @endforeach

    </section>

</div>

@endsection