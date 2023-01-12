
<form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
    @csrf

    <h1>Checklist</h1>

    <table>
        <tr>
            <td width="1%"><input type="checkbox" name="todo_kvk" {{ $screening->todo_checks['todo_kvk'] ?? '' ? 'checked' : '' }}></td>
            <td>Checked KVK information</td>
        </tr>
        <tr>
            <td width="1%"><input type="checkbox" name="todo_big" {{ $screening->todo_checks['todo_big'] ?? '' ? 'checked' : '' }}></td>
            <td>Checked BIG registry</td>
        </tr>
        <tr>
            <td width="1%"><input type="checkbox" name="todo_website" {{ $screening->todo_checks['todo_website'] ?? '' ? 'checked' : '' }}></td>
            <td>Checked website</td>
        </tr>
        <tr>
            <td width="1%"><input type="checkbox" name="todo_phone" {{ $screening->todo_checks['todo_phone'] ?? '' ? 'checked' : '' }}></td>
            <td>Nagebeld naar <a href="tel:{{$screening->request_data['phone'] ?? ''}}">{{$screening->todo_checks['phone'] ?? ''}}</a></td>
        </tr>
        <tr>
            <td width="1%"><input type="checkbox" name="todo_mail" {{ $screening->todo_checks['todo_mail'] ?? '' ? 'checked' : '' }}></td>
            <td>Nagemailed naar <a href="mailto:{{$screening->request_data['email'] ?? ''}}">{{$screening->todo_checks['email'] ?? ''}}</a></td>
        </tr>
        <tr>
            <td width="1%"><input type="checkbox" name="todo_ticket" {{ $screening->todo_checks['todo_ticket'] ?? '' ? 'checked' : '' }}></td>
            <td><label>Ticket Nr:</label><input type="text" name="todo_ticket_nr" value="{{$screening->todo_checks['todo_ticket_nr'] ?? ''}}"></td>
        </tr>
    </table>


    <button class="button" name="todo_update" type="submit">Save</button>
</form>
