@extends('layouts.guest')

@section('content')
    <!-- {{ Auth::User() }} -->
<section class="form-view">
    <div>
        <form method="POST" action="{{ route('registration.request') }}" class="horizontal-view" id="register-vaccination">
            <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
            @csrf

            <p class="explanation">{{ __('form.bsnInfo') }}</p>

            <fieldset data-collect="bsn">
                <legend>{{ __('form.persoonsgegevens') }}</legend>

                {{-- Content provided via JavaScript --}}
                <p class="error hidden" id="name_status_text"></p>

                <div class="required">
                    <label for="birthDate">{{ __('form.birthDate') }}</label>
                    <div>
                        <span class="nota-bene">{{ __('form.This field is required') }}</span>
                        <input id="birthDate" name="holder[birthDate]" required data-collect-element="date_of_birth">
                    </div>
                </div>
                <div>
                    <label for="BSN">{{ __('form.BSN') }}</label>
                    <div>
                        <input type="text" name="BSN" id="BSN" pattern="[0-9]{8,9}" data-ro-validate="BSN" data-collect-element="bsn">
                    </div>
                </div>
                <div class="required" data-autocompleted-by="bsn">
                    <label for="firstName">{{ __('form.firstName') }}</label>
                    <div>
                        <span class="nota-bene">{{ __('form.This field is required') }}</span>
                        <input id="firstName" name="holder[firstName]" required type="text" data-collect-element="first_name">
                    </div>
                </div>
                <div class="required" data-autocompleted-by="bsn">
                    <label for="lastName">{{ __('form.Surname(s) /given name(s)') }}</label>
                    <div>
                        <span class="nota-bene">{{ __('form.This field is required') }}</span>
                        <input id="lastName" name="holder[lastName]" required type="text" data-collect-element="last_name">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <label class="akvi_eventType">{{ __('form.eventType') }}</label>
                <div>
                    <div>
                        <input id="eventType-vaccination" name="eventType" type="radio" value="vaccination" data-optional-trigger>
                        <label for="eventType-vaccination">{{ __('form.eventTypeVaccination') }}</label>
                    </div>
                    <div>
                        <input id="eventType-recovery" name="eventType" type="radio" value="recovery" data-optional-trigger>
                        <label for="eventType-recovery">{{  __('form.eventTypeRecovery')  }}</label>
                    </div>
                    <div>
                        <input id="eventType-test" name="eventType" type="radio" value="test" data-optional-trigger>
                        <label for="eventType-test">{{ __('form.eventTypeTest') }}</label>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>
    <datalist id="hpkcodes"></datalist>
</section>

<template data-optional="vaccination">
    <fieldset>
        <legend>{{ __('form.eventTypeVaccination') }}</legend>
        <div>
            <label for="hpkCode">{{ __('form.hpkCode') }}</label>
            <input id="hpkCode" list="hpkcodes" name="events[hpkCode]" type="text">
        </div>
        <div class="required">
            <label for="date">{{ __('form.vaccinationDate') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="date" name="events[date]" required type="date">
            </div>
        </div>

        <div class="required">
            <label for="brand">{{ __('form.brand') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="brand" name="events[brand]" required type="text">
            </div>
        </div>
        <!--/*/ Optional Fields /*/-->
        <div>
            <!-- If this vaccination is enough to be fully vaccinated -->
            <label for="completedByMedicalStatement">{{ __('form.completedBy') }}</label>
            <div>
                <div>
                    <input id="completedByMedicalStatement-true" name="events[completedByMedicalStatement]" type="checkbox" value="1">
                    <label for="completedByMedicalStatement-true">{{ __('form.medicalStatement') }}</label>
                </div>
                <div>
                    <input id="completedByMedicalStatement-false" name="events[completedByMedicalStatement]" type="checkbox" value="0">
                    <label for="completedByMedicalStatement-false">{{ __('form.personalStatement') }}</label>
                </div>
            </div>
        </div>

        <div>
            <!-- iso 3166 3-letter country field -->
            <label for="country">{{ __('form.country') }}</label>
            <div>
                <input id="country" name="events[country]" type="text">
            </div>
        </div>
        <div>
            <label for="doseNumber">{{ __('form.doseNumber') }}</label>
            <input id="doseNumber" name="events[doseNumber]" type="number">
        </div>
        <div>
            <!-- Can be left blank if hpkCode is entered. -->
            <label for="manufacturer-1">{{ __('form.manufacturer') }}</label>
            <input id="manufacturer-1" name="events[manufacturer]" type="text">
        </div>
        <div>
            <!-- Will be based on business rules / brand info if left out -->
            <label for="totalDoses">{{ __('form.totalDoses') }}</label>
            <input id="totalDoses" name="events[totalDoses]" type="number">
        </div>
        <div>
            <!-- Can be left blank if hpkCode is entered -->
            <label for="type-1">{{ __('form.vaccinType') }}</label>
            <input id="type-1" name="events[type]" type="text">
        </div>
    </fieldset>
</template>

<template data-optional="recovery">
    <fieldset>
        <legend>{{ __('form.eventTypeRecovery') }}</legend>
        <div class="required">
            <label for="sampleDate-1">{{ __('form.sampleDate') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="sampleDate-1" name="events[sampleDate]" required type="date">
            </div>
        </div>
        <div>
            <!-- iso 3166 3-letter country field -->
            <label for="testCountry">{{ __('form.country') }}</label>
            <input id="testCountry" name="events[country]" type="text">
        </div>
        <div class="required">
            <label for="validFrom">{{ __('form.validFrom') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="validFrom" name="events[validFrom]" required type="date">
            </div>
        </div>
    </fieldset>
</template>

<template data-optional="test">
    <fieldset>
        <legend>{{  __('form.eventTypeTest') }}</legend>
        <div class="required">
            <label for="facility">{{ __('form.facility') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="facility" name="events[facility]" required type="text">
            </div>
        </div>
        <div class="required">
            <label for="manufacturer-2">{{ __('form.manufacturer') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="manufacturer-2" name="events[manufacturer]" required type="text">
            </div>
        </div>
        <div class="required">
            <label for="name">{{ __('form.product') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="name" name="events[name]" required type="text">
            </div>
        </div>

        <div class="required">
            <label for="type-2">{{ __('form.testType') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="type-2" name="events[type]" required type="text">
            </div>
        </div>
        <div class="required">
            <label for="sampleDate-2">{{ __('form.sampleDate') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="sampleDate-2" name="events[sampleDate]" required type="date">
            </div>
        </div>
        <div class="required">
            <label for="resultDate">{{ __('form.resultDate') }}</label>
            <div>
                <span class="nota-bene">{{ __('form.This field is required') }}</span>
                <input id="resultDate" name="events[resultDate]" required type="date">
            </div>
        </div>
    </fieldset>
</template>

<template data-optional="*">
    <button type="submit">{{ __('form.request') }}</button>
</template>

{{-- @TODO: Move JS to resources directory --}}

<script>
    (function () {
        let triggers = document.querySelectorAll('[data-optional-trigger]');
        let root = document.querySelector('form');

        triggers.forEach(trigger => {
            trigger.addEventListener('input', e => {
                if (trigger.checked) {
                    let value = trigger.value;
                    let options = document.querySelectorAll('[data-optional]');
                    options.forEach(optional => {
                        if (optional.dataset.optional === value || optional.dataset.optional === "*") {
                            if (optional.tagName === 'TEMPLATE') {
                                let clone = null;
                                if ( ! optional.content) { //IE11
                                    clone = document.createElement('div');
                                    clone.innerHTML = optional.innerHTML;
                                } else {
                                    clone = optional.content.cloneNode(true);
                                }
                                let el = clone.firstElementChild;
                                el.dataset.optional = value;
                                root.appendChild(el);
                            } else {
                                // nothing to do, element is already in the dom
                            }
                        } else if (optional.tagName !== 'TEMPLATE') {
                            optional.remove();
                        }
                    });
                }
            });
        });
    })();
</script>
<script>
    fetch('/hpkcodes')
        .then(response => {
            if (response.ok) {
                return response.json();
            } else {
                throw new Error('Kan de hpkcodes niet ophalen', response.status);
            }
        })
        .then(codes => {
            let list = document.getElementById('hpkcodes');
            let html = '';
            codes.hpk_codes.forEach(code => {
                html += `<option value="${code.lot_number}-${code.hpk_code}">${code.lot_number} ( ${code.product_name} ${code.entry_date}..${code.expiration_date} )</option>`;
            })
            list.innerHTML = html;
        });
</script>
@endsection
