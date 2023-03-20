@if (in_array(\App\Role::ADMIN, $attributes->get('availableRoles')))
    <div class="checkbox">
        <div class="horizontal-view">
            <input @if ($disabled) disabled @endif type="checkbox" id="admin_role" value="{{\App\Role::ADMIN}}" name="roles[]" @if (isset($user) && $user->hasRole(\App\Role::ADMIN)) checked @endif />
            <div>
                <label for="admin_role">{{__('Has role: Administrator')}} @if (\App\Role::isSupportingRole(\App\Role::ADMIN))<small>({{__("supporting")}})</small>@endif</label>
                <span class="nota-bene">{{__('This user has all permissions')}}</span>
            </div>
        </div>
    </div>
@endif

@if (in_array(\App\Role::VIEP_USER_MANAGEMENT, $attributes->get('availableRoles')))
    <div class="checkbox">
        <div class="horizontal-view">
            <input @if ($disabled) disabled @endif type="checkbox" id="specimen_role" value="{{\App\Role::VIEP_USER_MANAGEMENT}}" name="roles[]" @if (isset($user) && $user->hasRole(\App\Role::VIEP_USER_MANAGEMENT)) checked @endif />
            <div>
                <label for="specimen_role">{{__('Has role: VIEP user management')}} @if (\App\Role::isSupportingRole(\App\Role::VIEP_USER_MANAGEMENT))<small>({{__("supporting")}})</small>@endif</label>
                <span class="nota-bene">{{__('This user can manage VIEP users')}}</span>
            </div>
        </div>
    </div>
@endif

@if (in_array(\App\Role::BRBA_USER_MANAGEMENT, $attributes->get('availableRoles')))
<div class="checkbox">
    <div class="horizontal-view">
        <input @if ($disabled) disabled @endif type="checkbox" id="registrator_role" value="{{\App\Role::BRBA_USER_MANAGEMENT}}" name="roles[]" @if (isset($user) && $user->hasRole(\App\Role::BRBA_USER_MANAGEMENT)) checked @endif />
        <div>
            <label for="registrator_role">{{__('Has role: BRBA user management')}} @if (\App\Role::isSupportingRole(\App\Role::BRBA_USER_MANAGEMENT))<small>({{__("supporting")}})</small>@endif</label>
            <span class="nota-bene">{{__('This user can manage BRBA users')}}</span>
        </div>
    </div>
</div>
@endif

@if (in_array(\App\Role::BRBA_PASSWORD_RESET, $attributes->get('availableRoles')))
<div class="checkbox">
    <div class="horizontal-view">
        <input @if ($disabled) disabled @endif type="checkbox" id="extra_hire_role" value="{{\App\Role::BRBA_PASSWORD_RESET}}" name="roles[]" @if (isset($user) && $user->hasRole(\App\Role::BRBA_PASSWORD_RESET)) checked @endif />
        <div>
            <label for="extra_hire_role">{{__('Has role: BRBA password reset')}} @if (\App\Role::isSupportingRole(\App\Role::BRBA_PASSWORD_RESET))<small>({{__("supporting")}})</small>@endif</label>
            <span class="nota-bene">{{__('This user is allowed to reset BRBA user credentials')}}</span>
        </div>
    </div>
</div>
@endif

@if (in_array(\App\Role::HPK_CODE_MANAGEMENT, $attributes->get('availableRoles')))
<div class="checkbox">
    <div class="horizontal-view">
        <input @if ($disabled) disabled @endif type="checkbox" id="hpk_role" value="{{\App\Role::HPK_CODE_MANAGEMENT}}" name="roles[]" @if (isset($user) && $user->hasRole(\App\Role::HPK_CODE_MANAGEMENT)) checked @endif />
        <div>
            <label for="hpk_role">{{__('Has role: HPK code management')}} @if (\App\Role::isSupportingRole(\App\Role::HPK_CODE_MANAGEMENT))<small>({{__("supporting")}})</small>@endif</label>
            <span class="nota-bene">{{__('This user can manage HPK codes')}}</span>
        </div>
    </div>
</div>
@endif

@if (in_array(\App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT, $attributes->get('availableRoles')))
<div class="checkbox">
    <div class="horizontal-view">
        <input @if ($disabled) disabled @endif type="checkbox" id="hpk_role" value="{{\App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT}}" name="roles[]" @if (isset($user) && $user->hasRole(\App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT)) checked @endif />
        <div>
            <label for="hpk_role">{{__('Has role: General Notifications management')}} @if (\App\Role::isSupportingRole(\App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT))<small>({{__("supporting")}})</small>@endif</label>
            <span class="nota-bene">{{__('This user can manage General Notifications')}}</span>
        </div>
    </div>
</div>
@endif

@if (in_array(\App\Role::SCREENING, $attributes->get('availableRoles')))
<div class="checkbox">
    <div class="horizontal-view">
        <input @if ($disabled) disabled @endif type="checkbox" id="screening_role" value="{{\App\Role::SCREENING}}" name="roles[]" @if (isset($user) && $user->hasRole(\App\Role::SCREENING)) checked @endif />
        <div>
            <label for="screening_role">{{__('Has role: Screening')}} @if (\App\Role::isSupportingRole(\App\Role::SCREENING))<small>({{__("supporting")}})</small>@endif</label>
            <span class="nota-bene">{{__('This user can do screening')}}</span>
        </div>
    </div>
</div>
@endif

@if (in_array(\App\Role::AUDITOR, $attributes->get('availableRoles')))
<div class="checkbox">
    <div class="horizontal-view">
        <input @if ($disabled) disabled @endif type="checkbox" id="auditor_role" value="{{\App\Role::AUDITOR}}" name="roles[]" @if (isset($user) && $user->hasRole(\App\Role::AUDITOR)) checked @endif />
        <div>
            <label for="auditor_role">{{__('Has role: Auditor')}} @if (\App\Role::isSupportingRole(\App\Role::AUDITOR))<small>({{__("Auditor")}})</small>@endif</label>
            <span class="nota-bene">{{__('This user can do auditing')}}</span>
        </div>
    </div>
</div>
@endif


