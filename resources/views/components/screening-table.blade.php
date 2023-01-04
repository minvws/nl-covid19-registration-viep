<form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
    @csrf

<table id="screening-table">
    <thead>
        <tr><th colspan=4>Screening</th></tr>
    </thead>
    <tr>
        <th>Naam</th>
        <td>{{$screening->name}}</td>

        <td nowrap>
            <label><input type="radio" id="physician_name_accept" name="physician_name" value="accept"> Accepted</label><br>
            <label><input type="radio" id="physician_name_reject" name="physician_name" value="reject"> Not accepted</label>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{$screening->email}}</td>
        <td>
            <label><input type="radio" id="physician_email_accept" name="physician_email" value="accept"> Accepted</label><br>
            <label><input type="radio" id="physician_email_reject" name="physician_email" value="reject"> Not accepted</label>
        </td>
        <td>Email naar: <a href="mailto:{{$screening->email}}">{{$screening->email}}</a></td>
    </tr>
    <tr>
        <th>Telefoon</th>
        <td>{{$screening->request_data['phone'] ?? ''}}</td>
        <td>
            <label><input type="radio" id="physician_phone_accept" name="physician_phone" value="accept"> Accepted</label><br>
            <label><input type="radio" id="physician_phone_reject" name="physician_phone" value="reject"> Not accepted</label>
        </td>
        <td>Bellen naar: {{$screening->request_data['phone'] ?? ''}}</td>
    </tr>
    <tr>
        <th>Organisation</th>
        <td>{{$screening->organisation}}</td>
        <td>
            <label><input type="radio" id="physician_org_accept" name="physician_org" value="accept"> Accepted</label><br>
            <label><input type="radio" id="physician_org_reject" name="physician_org" value="reject"> Not accepted</label>
        </td>
        <td>&nbsp;</td>
    </tr>
    <tr>
          <th>Aanmelddatum</th>
          <td>{{$screening->created_at->format('d-m-Y h:i:s')}}</td>
          <td>
              <label><input type="radio" id="physician_date_accept" name="physician_date" value="accept"> Accepted</label><br>
              <label><input type="radio" id="physician_date_reject" name="physician_date" value="reject"> Not accepted</label>
          </td>
          <td>&nbsp;</td>
      </tr>

    <thead>
    <tr><th colspan=4>Meta data</th></tr>
    </thead>

    <tr>
          <th>IP Address</th>
          <td>
              {{$screening->request_data['metadata']['ip'] ?? ''}}<br>
              <br>

              @php $ipInfo = @geoip($screening->request_data['metadata']['ip']); @endphp
              GeoIP: {{ $ipInfo->city ?? '' }}, {{ $ipInfo->state ?? '' }}, {{ $ipInfo->country ?? '' }}
          </td>
          <td>
              <label><input type="radio" id="meta_ip_accept" name="meta_ip" value="accept"> Accepted</label><br>
              <label><input type="radio" id="meta_ip_reject" name="meta_ip" value="reject"> Not accepted</label>
          </td>
          <td>
          </td>
      </tr>
    <tr>
          <th>User agent</th>
          <td>{{$screening->request_data['metadata']['useragent'] ?? ''}}</td>
          <td>
              <label><input type="radio" id="meta_ua_accept" name="meta_ua" value="accept"> Accepted</label><br>
              <label><input type="radio" id="meta_ua_reject" name="meta_ua" value="reject"> Not accepted</label>
          </td>
          <td>&nbsp;</td>
      </tr>

    <thead>
    <tr><th colspan=4>Aflever informatie</th></tr>
    </thead>

    <tr>
          <th>Naam</th>
          <td>{{$screening->request_data['delivery_name'] ?? ''}}</td>
          <td>
              <label><input type="radio" id="delivery_name_accept" name="delivery_name" value="accept"> Accepted</label><br>
              <label><input type="radio" id="delivery_name_reject" name="delivery_name" value="reject"> Not accepted</label>
          </td>
          <td>&nbsp;</td>
      </tr>
    <tr>
          <th>Zipcode</th>
          <td>{{$screening->request_data['delivery_zipcode'] ?? ''}}</td>
          <td>
              <label><input type="radio" id="delivery_zipcode_accept" name="delivery_zipcode" value="accept"> Accepted</label><br>
              <label><input type="radio" id="delivery_zipcode_reject" name="delivery_zipcode" value="reject"> Not accepted</label>
          </td>
          <td>&nbsp;</td>
      </tr>
    <tr>
          <th>Huis nummer</th>
          <td>{{$screening->request_data['delivery_house_number'] ?? ''}}</td>
          <td>
              <label><input type="radio" id="delivery_housenr_accept" name="delivery_housenr" value="accept"> Accepted</label><br>
              <label><input type="radio" id="delivery_housenr_reject" name="delivery_housenr" value="reject"> Not accepted</label>
          </td>
          <td>&nbsp;</td>
      </tr>
    <tr>
          <th>BAG Result</th>
          <td>{{$screening->request_data['delivery_bag_result']['omschrijving'] ?? ''}}</td>
          <td>
              <label><input type="radio" id="delivery_bag_accept" name="delivery_bag" value="accept"> Accepted</label><br>
              <label><input type="radio" id="delivery_bag_reject" name="delivery_bag" value="reject"> Not accepted</label>
          </td>
          <td>&nbsp;</td>
      </tr>


@foreach ($screening->request_data['organisations'] ?? [] as $idx => $org)
               <thead>
               <tr><th colspan=4>Organisation '{{$org['practice_name']}}'</th></tr>
               </thead>

               <tr>
                     <th>Naam</th>
                     <td>{{$org['practice_name']}}</td>
                     <td>
                         <label><input type="radio" id="org_{{$idx}}_name_accept" name="org_{{$idx}}_name" value="accept"> Accepted</label><br>
                         <label><input type="radio" id="org_{{$idx}}_name_reject" name="org_{{$idx}}_name" value="reject"> Not accepted</label>
                     </td>
                     <td>&nbsp;</td>
                 </tr>

               <tr>
                     <th>Phone number</th>
                     <td>{{$org['practice_phone']}}</td>
                     <td>
                         <label><input type="radio" id="org_{{$idx}}_phone_accept" name="org_{{$idx}}_phone" value="accept"> Accepted</label><br>
                         <label><input type="radio" id="org_{{$idx}}_phone_reject" name="org_{{$idx}}_phone" value="reject"> Not accepted</label>
                     </td>
                     <td>&nbsp;</td>
                 </tr>

               <tr>
                     <th>Commerce number</th>
                     <td>{{$org['commerce_number']}}</td>
                     <td>
                         <label><input type="radio" id="org_{{$idx}}_commercenr_accept" name="org_{{$idx}}_commercenr" value="accept"> Accepted</label><br>
                         <label><input type="radio" id="org_{{$idx}}_commercenr_reject" name="org_{{$idx}}_commercenr" value="reject"> Not accepted</label>
                     </td>
                     <td>&nbsp;</td>
                 </tr>

               <tr>
                     <th>Zipcode</th>
                     <td>{{$org['zipcode']}}</td>
                     <td>
                         <label><input type="radio" id="org_{{$idx}}_zipcode_accept" name="org_{{$idx}}_zipcode" value="accept"> Accepted</label><br>
                         <label><input type="radio" id="org_{{$idx}}_zipcode_reject" name="org_{{$idx}}_zipcode" value="reject"> Not accepted</label>
                     </td>
                     <td>&nbsp;</td>
                 </tr>

               <tr>
                     <th>House number</th>
                     <td>{{$org['house_number']}}</td>
                     <td>
                         <label><input type="radio" id="org_{{$idx}}_housenr_accept" name="org_{{$idx}}_housenr" value="accept"> Accepted</label><br>
                         <label><input type="radio" id="org_{{$idx}}_housenr_reject" name="org_{{$idx}}_housenr" value="reject"> Not accepted</label>
                     </td>
                     <td>&nbsp;</td>
                 </tr>

               <tr>
                     <th>BAG Result</th>
                     <td>{{$org['bag_info']['omschrijving']}}</td>
                     <td>
                         <label><input type="radio" id="org_{{$idx}}_bag_accept" name="org_{{$idx}}_bag" value="accept"> Accepted</label><br>
                         <label><input type="radio" id="org_{{$idx}}_bag_reject" name="org_{{$idx}}_bag" value="reject"> Not accepted</label>
                     </td>
                     <td>&nbsp;</td>
                 </tr>

               <tr>
                     <th>KVK info</th>
                     <td>
                         <table>
                             <tr><td>Number</td><td>{{$org['kvk_info']['kvkNummer']}}</td></tr>
                             <tr><td>Type</td><td>{{$org['kvk_info']['type']}}</td></tr>
                             <tr><td>Vestigingsnummer</td><td>{{$org['kvk_info']['vestigingsnummer']}}</td></tr>
                             <tr><td>Handelsnaam</td><td>{{$org['kvk_info']['handelsnaam']}}</td></tr>
                             <tr><td>Straatnaam</td><td>{{$org['kvk_info']['straatnaam']}}</td></tr>
                             <tr><td>Plaats</td><td>{{$org['kvk_info']['plaats']}}</td></tr>
                             <tr><td></td><td></td></tr>
                         </table>
                     </td>
                     <td>
                         <label><input type="radio" id="org_{{$idx}}_kvk_accept" name="org_{{$idx}}_kvk" value="accept"> Accepted</label><br>
                         <label><input type="radio" id="org_{{$idx}}_kvk_reject" name="org_{{$idx}}_kvk" value="reject"> Not accepted</label>
                     </td>
                     <td>&nbsp;</td>
                 </tr>
               <tr>
       @endforeach
           </table>

    <strong>Accepted/Rejected: <span id="acc_rej">0/0</span></strong>

    <textarea name="remark" placeholder="Additional information"></textarea>
    <button class="button" name="prop_update" type="submit">Update accepts/rejects</button>
</form>
