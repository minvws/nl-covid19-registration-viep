@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('Pending Jobs')}}</h1>

        <div class="horizontal-scroll">
            <table>
                <thead>
                  <tr>
                    <th scope="col">{{__('Email')}}</th>
                    <th scope="col">{{__('Since')}}</th>
                    <th scope="col">{{__('Type')}}</th>
                    <th scope="col">{{__('Address')}}</th>
                    <th scope="col">{{__('Action')}}</th>
                  </tr>
                </thead>
                <tbody>
@foreach ($jobs as $job)
                  <tr>
                    <td>{{ $job->email }}</td>
                    <td>
                        {{ $job->created_at }}<br>
                        <small>{{ $job->created_at->diffForHumans() }}</small>
                    </td>
                    <td>{{ $job->job_type }}</td>
                    <td align="center">
                        <i class="ro-icon {{ $job->hasAddress() ? "ro-icon-check" : "ro-icon-close" }}"></i>
                    </td>
                    <td>
                        <div>
                            @writeaccess
                            <form method="POST" action={{route('jobs.post')}}>
                                @csrf
                                <input type="hidden" name="id" value="{{ $job->id }}">
                                <input type="submit" name="cmd" value="Accept">
                            </form>
                            <form method="POST" action={{route('jobs.post')}}>
                                @csrf
                                <input type="hidden" name="id" value="{{ $job->id }}">
                                <input type="submit" name="cmd" value="Delete">
                            </form>
                            @role('admin')
                                <a class="" href="{{ $job->getEditLink() }}">Profile</a>
                            @endrole
                            @else
                                @role('admin')
                                <a class="" href="{{ $job->getViewLink() }}">Profile</a>
                                @endrole
                            @endwriteaccess
                        </div>
                    </td>
                  </tr>
@endforeach
                </tbody>
            </table>
        </div>

    </div></article>
@endsection
