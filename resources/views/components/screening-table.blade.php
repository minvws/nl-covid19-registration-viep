<form method="post" id="screening-table-form" action="{{route('screening.update', ['id' => $screening->id])}}">
    @csrf

<table id="screening-table">
    <thead>
        <tr><th colspan=4>Screening</th></tr>
    </thead>
    <tr>
        <th>Naam</th>
        <td><input type="text" name="fields[name]" value="{{$screening->name}}"></td>

        <td nowrap>
            <label>
                <select name="checks[physician_name]">
                    <option value=""></option>
                    <option value="accept">Accepted</option>
                    <option value="not_checked">Not Checked</option>
                </select>
            </label>
        </td>
    </tr>
    <tr>
        <th>Email</th>
        <td><input type="email" name="fields[email]" value="{{$screening->email}}"></td>
        <td>
            <label>
                <select name="checks[physician_email]">
                    <option value=""></option>
                    <option value="accept">Accepted</option>
                    <option value="not_checked">Not Checked</option>
                </select>
            </label>
        </td>
    </tr>
    <tr>
        <th>Telefoon</th>
        <td><input type="text" name="fields[req_phone]" value="{{$screening->request_data['phone'] ?? ''}}"></td>
        <td>
            <label>
                <select name="checks[physician_phone]">
                    <option value=""></option>
                    <option value="accept">Accepted</option>
                    <option value="not_checked">Not Checked</option>
                </select>
            </label>
        </td>
    </tr>
    <tr>
        <th>Organisation</th>
        <td>{{$screening->organisation}}</td>
        <td>
            <label>
                <select name="checks[physician_org]">
                    <option value=""></option>
                    <option value="accept">Accepted</option>
                    <option value="not_checked">Not Checked</option>
                </select>
            </label>
        </td>
    </tr>
    <tr>
          <th>Aanmelddatum</th>
          <td>{{$screening->created_at->format('d-m-Y h:i:s')}}</td>
          <td>
              <label>
                  <select name="checks[physician_date]">
                      <option value=""></option>
                      <option value="accept">Accepted</option>
                      <option value="not_checked">Not Checked</option>
                  </select>
              </label>
          </td>
      </tr>

    <thead>
    <tr><th colspan=4>Meta data</th></tr>
    </thead>

    <tr>
          <th>IP Address</th>
          <td>
              {{$screening->request_data['metadata']['ip'] ?? ''}}<br>
          </td>
          <td>
              <label>
                  <select name="checks[meta_ip]">
                      <option value=""></option>
                      <option value="accept">Accepted</option>
                      <option value="not_checked">Not Checked</option>
                  </select>
              </label>
          </td>
      </tr>
    <tr>
          <th>User agent</th>
          <td>{{$screening->request_data['metadata']['useragent'] ?? ''}}</td>
          <td>
              <label>
                  <select name="checks[meta_ua]">
                      <option value=""></option>
                      <option value="accept">Accepted</option>
                      <option value="not_checked">Not Checked</option>
                  </select>
              </label>
          </td>
      </tr>

    <thead>
    <tr><th colspan=4>Aflever informatie</th></tr>
    </thead>

    <tr>
          <th>Naam</th>
          <td><input type="text" name="fields[req_delivery_name]" value="{{$screening->request_data['delivery_name'] ?? ''}}"></td>
          <td>
              <label>
                  <select name="checks[delivery_name]">
                      <option value=""></option>
                      <option value="accept">Accepted</option>
                      <option value="not_checked">Not Checked</option>
                  </select>
              </label>
          </td>
      </tr>
    <tr>
          <th>Zipcode</th>
          <td><input type="text" name="fields[req_delivery_zipcode]" value="{{$screening->request_data['delivery_zipcode'] ?? ''}}"></td>
          <td>
              <label>
                  <select name="checks[delivery_zipcode]">
                      <option value=""></option>
                      <option value="accept">Accepted</option>
                      <option value="not_checked">Not Checked</option>
                  </select>
              </label>
          </td>
      </tr>
    <tr>
          <th>Huis nummer</th>
          <td><input type="text" name="fields[req_delivery_house_number]" value="{{$screening->request_data['delivery_house_number'] ?? ''}}"></td>
          <td>
              <label>
                  <select name="checks[delivery_housenr]">
                      <option value=""></option>
                      <option value="accept">Accepted</option>
                      <option value="not_checked">Not Checked</option>
                  </select>
              </label>
          </td>
      </tr>
    <tr>
          <th>BAG Result</th>
          <td>{{$screening->request_data['delivery_bag_result']['omschrijving'] ?? ''}}</td>
          <td>
              <label>
                  <select name="checks[delivery_bag]">
                      <option value=""></option>
                      <option value="accept">Accepted</option>
                      <option value="not_checked">Not Checked</option>
                  </select>
              </label>
          </td>
      </tr>


@foreach ($screening->request_data['organisations'] ?? [] as $idx => $org)
               <thead>
               <tr><th colspan=4>Organisation '{{$org['practice_name']}}'</th></tr>
               </thead>

               <tr>
                     <th>Naam</th>
                     <td><input type="text" name="fields[org][{{$idx}}][practice_name]" value="{{$org['practice_name']}}"></td>
                     <td>
                         <label>
                             <select name="checks[org][{{$idx}}][name]">
                                 <option value=""></option>
                                 <option value="accept">Accepted</option>
                                 <option value="not_checked">Not Checked</option>
                             </select>
                         </label>
                     </td>
                 </tr>

               <tr>
                     <th>Phone number</th>
                   <td><input type="text" name="fields[org][{{$idx}}][practice_phone]" value="{{$org['practice_phone']}}"></td>
                     <td>
                         <label>
                             <select name="checks[org][{{$idx}}][phone]">
                                 <option value=""></option>
                                 <option value="accept">Accepted</option>
                                 <option value="not_checked">Not Checked</option>
                             </select>
                         </label>
                     </td>
                 </tr>

               <tr>
                     <th>Commerce number</th>
                   <td><input type="text" name="fields[org][{{$idx}}][commerce_number]" value="{{$org['commerce_number']}}"></td>
                     <td>
                         <label>
                             <select name="checks[org][{{$idx}}][commerce_nr]">
                                 <option value=""></option>
                                 <option value="accept">Accepted</option>
                                 <option value="not_checked">Not Checked</option>
                             </select>
                         </label>
                     </td>
                 </tr>

               <tr>
                     <th>Zipcode</th>
                     <td><input type="text" name="fields[org][{{$idx}}][zipcode]" value="{{$org['zipcode']}}"></td>
                     <td>
                         <label>
                             <select name="checks[org][{{$idx}}][zipcode]">
                                 <option value=""></option>
                                 <option value="accept">Accepted</option>
                                 <option value="not_checked">Not Checked</option>
                             </select>
                         </label>
                     </td>
                 </tr>

               <tr>
                     <th>House number</th>
                     <td><input type="text" name="fields[org][{{$idx}}][house_number]" value="{{$org['house_number']}}"></td>
                     <td>
                         <label>
                             <select name="checks[org][{{$idx}}][housenr]">
                                 <option value=""></option>
                                 <option value="accept">Accepted</option>
                                 <option value="not_checked">Not Checked</option>
                             </select>
                         </label>
                     </td>
                 </tr>

               <tr>
                     <th>BAG Result</th>
                     <td>{{$org['bag_info']['omschrijving']}}</td>
                     <td>
                         <label>
                             <select name="checks[org][{{$idx}}][bag]">
                                 <option value=""></option>
                                 <option value="accept">Accepted</option>
                                 <option value="not_checked">Not Checked</option>
                             </select>
                         </label>
                     </td>
                 </tr>

               <tr>
                     <th>KVK info</th>
                     <td>
                         <table>
                             <tr><td>Number</td><td>{{$org['kvk_info']['_embedded']['hoofdvestiging']['kvkNummer'] ?? ''}}</td></tr>
                             <tr><td>Type</td><td>{{$org['kvk_info']['_embedded']['eigenaar']['rechtsvorm'] ?? ''}}</td></tr>
                             <tr><td>Vestigingsnummer</td><td>{{$org['kvk_info']['_embedded']['hoofdvestiging']['vestigingsnummer'] ?? ''}}</td></tr>
                             <tr><td>Handelsna(a)m(en)</td><td>
                                     {{$org['kvk_info']['_embedded']['hoofdvestiging']['eersteHandelsnaam'] ?? ''}}<br>
                                         @foreach (($org['kvk_info']['handelsnamen'] ?? []) as $handelsnaam)
                                             <br><i>{{$handelsnaam['naam'] ?? ''}}</i>
                                         @endforeach
                                 </td>
                             </tr>
                             @foreach ($org['kvk_info']['_embedded']['hoofdvestiging']['adressen'] as $address)
                                <tr><th colspan=2>Adress</th></tr>
                                 <tr><td>Type</td><td>{{$address['type'] ?? ''}}</td></tr>
                                <tr><td>Straatnaam</td><td>{{$address['volledigAdres'] ?? ''}}</td></tr>
                                <tr><td>Huisnummer / toevoeging</td><td>{{$address['huisnummer'] ?? ''}} {{$address['toevoegingAdres'] ?? ''}}</td></tr>
                                <tr><td>Postcode</td><td>{{$address['postcode'] ?? ''}}</td></tr>
                                <tr><td>Plaats</td><td>{{$address['plaats'] ?? ''}}</td></tr>
                                <tr><td>Land</td><td>{{$address['land'] ?? ''}}</td></tr>
                                <tr><td></td><td></td></tr>
                              @endforeach
                         </table>

                     </td>
                     <td>
                         <label>
                             <select name="checks[org][{{$idx}}][kvk]">
                                 <option value=""></option>
                                 <option value="accept">Accepted</option>
                                 <option value="not_checked">Not Checked</option>
                             </select>
                         </label>
                     </td>
                 </tr>
               <tr>
       @endforeach
           </table>

    <textarea name="remark" placeholder="Additional information"></textarea>
    <input type="hidden" name="check_update" value="check_update">
    <button class="button" name="check_update" type="submit">Save</button>
</form>
