@extends('layouts.app')

<style>
    .success {
        background-color: #d4fcd4 !important;
    }
    .danger {
        background-color: #ffd1d1 !important;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const radios = document.querySelectorAll('input[type="radio"]');

        radios.forEach(radio => {
            console.log("radio", radio);

            radio.addEventListener('change', () => {
                console.log("radio: ", radio.id);
                console.log(radio.id.indexOf("_accept"));

                if (radio.id.indexOf("_accept") > -1) {
                    const tr = radio.closest('tr');
                    tr.classList.add('success');
                    tr.classList.remove('danger');
                } else {
                    const tr = radio.closest('tr');
                    tr.classList.remove('success');
                    tr.classList.add('danger');
                }
            });
        });
    });

</script>

@section('content')

    <article>
        <div>
            <p class="explanation">This screening is first screening page. You can move it to second screening or reject it directly.</p>
            <br>
            <br>
            <br>

            <section>
                <p>Globale informatie</p>

                <table>
                    <tr class="danger">
                        <th>Naam</th>
                        <td>{{$screening->name}}</td>
                        <td>
                            <label><input type="radio" id="name_accept" name="name"> Accepted</label><br>
                            <label><input type="radio" id="name_reject" name="name"> Not accepted</label>
                        </td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr class="success">
                        <th>Email</th>
                        <td>{{$screening->email}}</td>
                        <td>
                            <label><input type="radio" id="email_accept" name="email"> Accepted</label><br>
                            <label><input type="radio" id="email_reject" name="email"> Not accepted</label>
                        </td>
                        <td>Email naar: <a href="mailto:{{$screening->email}}">{{$screening->email}}</a></td>
                    </tr>
                    <tr>
                        <th>Telefoon</th>
                        <td>{{$screening->request_data['phone'] ?? ''}}</td>
                        <td>
                            <label><input type="radio" id="phone_accept" name="phone"> Accepted</label><br>
                            <label><input type="radio" id="phone_reject" name="phone"> Not accepted</label>
                        </td>
                        <td>Bellen naar: {{$screening->request_data['phone'] ?? ''}}</td>
                    </tr>
                    <tr>
                        <th>Organisation</th>
                        <td>{{$screening->organisation}}</td>
                        <td>
                            <label><input type="radio" id="org_accept" name="org"> Accepted</label><br>
                            <label><input type="radio" id="org_reject" name="org"> Not accepted</label>
                        </td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                          <th>Aanmelddatum</th>
                          <td>{{$screening->created_at->format('d-m-Y h:i:s')}}</td>
                          <td>
                              <label><input type="radio" id="date_accept" name="date"> Accepted</label><br>
                              <label><input type="radio" id="date_reject" name="date"> Not accepted</label>
                          </td>
                          <td>&nbsp;</td>
                      </tr>

                </table>

            </section>




            <div class="tiles column-2">
              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::SECOND}}">
                      <input type="submit" value="Accept request for second screening">
                  </form>

              </div>

              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <textarea name="remark" placeholder="Reason for rejection"></textarea>
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                      <input type="submit" value="Reject request">
                  </form>
              </div>
            </div>





            <hr>

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
