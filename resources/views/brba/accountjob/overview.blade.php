@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('BRBA Account Requests')}}</h1>

        <div class="horizontal-scroll nowrap">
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
                    <td>{{ \Carbon\Carbon::createFromTimeStamp($job->created_at)->format('d-m-Y H:i:s') }}</td>
                    <td>{{ $job->job_type }}</td>
                    <td>{{ $job->user_table }}</td>
                    <td nowrap>
                        <div class="horizontal-view">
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
                        </div>
                    </td>
                  </tr>
@endforeach
                </tbody>
            </table>
        </div>
    </div>
</article>

<article>
    <div>
        <h2>{{__('Account Request History')}}</h2>
        <div class="horizontal-scroll nowrap">
            <table>
                <thead>
                  <tr>
                    <th scope="col" nowrap> @sortablelink('email', __('E-mail')) </th>
                    <th scope="col">{{__('Resolved at')}}</th>
                    <th scope="col">{{__('Request')}}</th>
                    <th scope="col">{{__('Status')}}</th>
                    <th scope="col">{{__('Action')}}</th>
                  </tr>
                </thead>
                <tbody>
@foreach ($history as $job)
                  <tr>
                    <td>{{ $job->email }}</td>
                    <td>{{ \Carbon\Carbon::createFromTimeStamp($job->resolved_at)->format('d-m-Y') }}</td>
                    <td>{{ $job->user_table }}</td>
                    <td>{{ $job->response ?? 'unknown status' }}</td>
                    <td>
                        @if (str_contains($job->response, "Accepted"))
                        <a class="button" href="{{ route("pdf.brba.download_email", ['email' => $job->email])}}">
                            <span class="ro-icon ro-icon-download"></span> {{__('Download PDF')}}
                        </a>
                        @endif
                    </td>
                  </tr>
@endforeach
                </tbody>
            </table>
        </div>

    </div></article>
@endsection
