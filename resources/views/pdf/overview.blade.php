@extends('layouts.app')

@section('content')

<article>
    <div>
        <form id="checkboxes" method="POST" action="{{route("pdf.${route}.batch_download")}}">
            @csrf
            <table>
                <thead>
                <tr>
                    <th scope="col"><input type="checkbox" id="toggle_all"></th>
                    <th scope="col">{{__('Name')}}</th>
                    <th scope="col">{{__('Email')}}</th>
                    <th scope="col">{{__('Download')}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($newUsers as $user)
                    <tr>
                        <td><input type="checkbox"
                           name="uuids[]"
                           value="{{$user->uuid}}"
                           @if ($user->downloaded_at === null)
                           checked=checked
                            @endif
                        />
                        </td>
                        <td>
                            {{ $user->name }} ({{ $user->id }})
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <a href="{{route("pdf.${route}.download", ['uuid' => $user->uuid])}}" class="button" style="margin: 0">{{__('Download PDF')}}</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <button type="submit" id="create_batch_button">{{__('Download PDF batch')}}</button>
        </form>

        <script>
            const toggleButton = document.querySelector("#toggle_all");
            toggleButton.addEventListener("click", function () {
                var inputs = document.querySelectorAll("tbody input[type='checkbox']")
                for (var i=0; i < inputs.length; i++) {
                    inputs[i].checked = toggleButton.checked;
                }
            });
        </script>

    </div>
</article>
@endsection
