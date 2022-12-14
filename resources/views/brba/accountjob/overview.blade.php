@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('BRBA Account Requests')}}</h1>
        <br>

        <div class="horizontal-scroll">
            <table>
                <thead>
                  <tr>
                    <th scope="col" nowrap> @sortablelink('email', __('E-mail')) </th>
                    <th scope="col">{{__('Since')}}</th>
                    <th scope="col">{{__('Request')}}</th>
                    <th scope="col">{{__('Type')}}</th>
                    <th scope="col">{{__('Action')}}</th>
                  </tr>
                </thead>
                <tbody>
@foreach ($jobs as $job)
                  <tr>
                    <td>{{ $job->email }}</td>
                    <td>{{ \Carbon\Carbon::createFromTimeStamp($job->created_at)->format('d-m-Y H:i') }}</td>
                    <td>{{ $job->job_type }}</td>
                    <td>{{ $job->user_table }}</td>
                    <td nowrap>
                        @writeaccess
                        <form method="post" action="{{ route("brba.accountjob.accept", ['id' => $job->id])}}">
                            @csrf
                            <button type="submit" class="btn btn-primary">{{__('Accept')}}</button>
                        </form>
                        <form method="post" action="{{ route("brba.accountjob.reject", ['id' => $job->id])}}">
                            @csrf
                            <button type="submit" class="btn btn-primary">{{__('Reject')}}</button>
                        </form>
                        @endwriteaccess
                    </td>
                  </tr>
@endforeach
                </tbody>
            </table>
        </div>


        <h1>{{__('Account Request History')}}</h1>
        <div class="horizontal-scroll">
            <table>
                <thead>
                  <tr>
                    <th scope="col" nowrap> @sortablelink('email', __('E-mail')) </th>
                    <th scope="col">{{__('Resolved at')}}</th>
                    <th scope="col">{{__('Request')}}</th>
                    <th scope="col">{{__('Type')}}</th>
                    <th scope="col">{{__('Status')}}</th>
                  </tr>
                </thead>
                <tbody>
@foreach ($history as $job)
                  <tr>
                    <td>{{ $job->email }}</td>
                    <td>{{ \Carbon\Carbon::createFromTimeStamp($job->resolved_at)->format('d-m-Y') }}</td>
                    <td>{{ $job->job_type }}</td>
                    <td>{{ $job->user_table }}</td>
                    <td>{{ $job->response ?? 'unknown status' }}</td>
                  </tr>
@endforeach
                </tbody>
            </table>
        </div>

    </div></article>
@endsection
