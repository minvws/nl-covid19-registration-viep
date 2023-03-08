<form method="post" id="screening-todo-form" action="{{route('screening.update', ['id' => $screening->id])}}">
    @csrf

    <h1>Checklist</h1>

    <table>
        <tr>
            <td width="1%">
                <input type="hidden" name="todos[kvk]" value="0"/>
                <input type="checkbox" name="todos[kvk]" {{ $screening->todo_checks['kvk'] ?? '' ? 'checked' : '' }} value="1">
            </td>
            <td>Checked KVK information</td>
        </tr>
        <tr>
            <td width="1%">
                <input type="hidden" name="todos[big]" value="0"/>
                <input type="checkbox" name="todos[big]" {{ $screening->todo_checks['big'] ?? '' ? 'checked' : '' }} value="1">
            </td>
            <td>Checked BIG registry</td>
        </tr>
        <tr>
            <td width="1%">
                <input type="hidden" name="todos[website]" value="0"/>
                <input type="checkbox" name="todos[website]" {{ $screening->todo_checks['website'] ?? '' ? 'checked' : '' }} value="1">
            </td>
            <td>Checked website</td>
        </tr>
        <tr>
            <td width="1%">
                <input type="hidden" name="todos[phone]" value="0"/>
                <input type="checkbox" name="todos[phone]" {{ $screening->todo_checks['phone'] ?? '' ? 'checked' : '' }} value="1">
            </td>
            <td>Nagebeld naar <a href="tel:{{$screening->request_data['phone'] ?? ''}}">{{$screening->request_data['phone'] ?? ''}}</a></td>
        </tr>
        <tr>
            <td width="1%">
                <input type="hidden" name="todos[email]" value="0"/>
                <input type="checkbox" name="todos[email]" {{ $screening->todo_checks['email'] ?? '' ? 'checked' : '' }} value="1">
            </td>
            <td>Nagemailed naar <a href="mailto:{{$screening->request_data['email'] ?? ''}}">{{$screening->request_data['email'] ?? ''}}</a></td>
        </tr>
        <tr>
            <td width="1%">
                <input type="hidden" name="todos[ticket]" value="0"/>
                <input type="checkbox" name="todos[ticket]" {{ $screening->todo_checks['ticket'] ?? '' ? 'checked' : '' }} value="1">
            </td>
            <td><label>Ticket Nr:</label><input type="text" name="todos[ticket_nr]" value="{{$screening->todo_checks['ticket_nr'] ?? ''}}"></td>
        </tr>
    </table>


    <input type="hidden" name="todo_update" value="todo_update">
    <button class="button" name="todo_update" type="submit">Save</button>
</form>
