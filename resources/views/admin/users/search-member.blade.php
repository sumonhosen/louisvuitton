@foreach($members as $key=>$member)
    <tr>
        <td>{{ $key+1 }}</td>
        <td>{{ $member->uaccid }}</td>
        <td>{{ $member->mobileCode ?? '' }}</td>
        <td>{{ $member->mobileNumber ?? '' }}</td>
        <td>{{ $member->name ?? '' }}</td>
        <td>{{ $member->invitationCode ?? '' }}</td>
        <td>{{ $member->referBy ?? '' }}</td>
        <td>
            {{ $member->creditScore ?? '' }}<br>
            <a href="javascript:void(0)" 
                onclick="creditScore({{ $member->id }}, '{{ $member->creditScore }}')" 
                class="btn btn-primary fs-12 rounded-0" 
                style="border-radius:50%; min-width:20px;">Score</a>
        </td>

        <td>
            <a href="javascript:void(0)" 
            onclick="memberLevel({{ $member->id }}, '{{ $member->memberLevel }}')" 
            class="btn btn-danger fs-12" 
            style="border-radius:50%; min-width:20px;">
                <i class="fa fa-eraser"></i>
            </a>
        
        </td>
        {{--<td>{{ $member->isSingular }}</td>
        <td> 
            <a href="javascript:void(0)" class="btn btn-primary btn-lg p-1 rounded-0" onclick="modifySingular({{ $member->id }}, '{{ $member->isSingular }}')"  style="min-width:23px;">Modify</a>
        </td> --}}
        
       <td>
            <div class="form-check form-switch">
                <input class="form-check-input px-5 py-3 withdraw-switch" 
                    type="checkbox"  id="withdrawSwitch{{$member->id ?? 1}}" 
                    {{ ($member->isWithdraw)?'checked':''}} data-id="{{$member->id ?? ''}}" >
            
            </div>
        </td>

        
        <td>{{ $member->transactionPassword }}</td>

        <td>{{ $member->parentId }}</td>
        <td>{{ $member->parentId }}</td>    
     
        <td>{{ $member->reputationPoint }}</td>
        <td>{{ $member->withdrawPassword }}</td>
        <td>
            <a href="javascript:void(0)" 
               onclick="updatePass('{{ $member->id }}')" 
               class="btn btn-sm btn-primary">
               Change Password
            </a>
        </td>
  
        <td></td>
        <td></td>
        
        <td></td>
        <td></td>
        <td class="text-center">
            <div class="d-flex justify-content-center align-items-center gap-2">
                <span class="text-danger fw-bold newOrder" data-id="{{ $member->id }}">{{ $member->noOfOrder }}</span>
                <a href="javascript:void(0)" onclick="resetOrder({{ $member->id }})"
                   class="btn btn-primary rounded-0 d-flex align-items-center justify-content-center p-1"
                   style="min-width: 25px; height: 25px;">
                    <i class="fa fa-eraser fs-14"></i>
                </a>
            </div>
        </td>
        <td>{{ $member->comission }}</td>
        <td>{{ $member->total_withdraw }}</td>


        <td>
           <div class="d-flex align-items-center gap-2">
                <span class="fw-bold newBonus" data-id="{{ $member->id }}">{{ $member->bonusBalance }}</span>
                <a href="javascript:void(0)" style="min-width:72px;"
                   onclick="bonusAmount({{ $member->id }})"
                   class="btn btn-primary btn-sm px-2 py-1 rounded-0">
                   Add
                </a>
            </div>
        </td>
        <td>{{ $member->total_order }}</td>
        <td>
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold rechargeBalance" data-id="{{ $member->id }}">{{ $member->balance }}</span>
                <a href="javascript:void(0)" style="min-width:72px;"
                   onclick="addAmount({{ $member->id }})"
                   class="btn btn-primary btn-sm px-2 py-1 rounded-0">
                   Recharge
                </a>
            </div>
        </td>
        <td>{{ $member->pendingBalance}}</td>
        
        <td>
            <div class="d-flex align-items-center gap-2">
                
                <a href="javascript:void(0)" style="min-width:72px;"
                   onclick="addAmountBonus({{ $member->id }})"
                   class="btn btn-primary btn-sm px-2 py-1 rounded-0">
                   Bonus
                </a>
            </div>
        </td>


        <td>
            <a href="javascript:void(0)"
               onclick="editMember(
                   '{{ $member->id }}',
                   '{{ addslashes($member->mobileCode) }}',
                   '{{ addslashes($member->mobileNumber) }}',
                   '{{ addslashes($member->name) }}',
                   '{{ addslashes($member->email) }}',
                   '{{ addslashes($member->rawPassword) }}',
                   '{{ addslashes($member->transactionPassword) }}',
                   '{{ addslashes($member->memberNote) }}',
                   '{{ $member->parentId }}',
                   '{{ $member->reputationPoint }}'
               )"
               class="btn btn-primary fs-12 p-2"
               style="border-radius:50%; min-width:20px;">
                <i class="fa fa-pencil fs-12"></i>
            </a>
        </td>

        
        <td>
            <a href="{{ route('admin.uninon-setting',$member->id)}}" style="min-width:120px;" class="btn btn-primary btn-lg p-1 m-1 w-40 rounded-0">Union List Setting</a>      
        </td>
        <td> <span class="fw-bold frozenUnfrozen {{ $member->status == 0 ? 'text-danger' : 'text-success' }}" data-id="{{ $member->id }}">{{ ($member->status==0) ? 'Frozen':'Unfrozen' }}</span></td>
        <td>
            <div class="dropdown">
                <a href="javascript:void(0)"
                class="btn btn-light rounded-0 ms-auto mx-1 fs-15 dropdown-toggle"
                id="dropdownMenuButton"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                    More
                </a>
                <ul class="dropdown-menu dropdown-menu-end custom-dropdown-width" style="min-width: 220px !important;padding:2.2rem 9px !important;" aria-labelledby="dropdownMenuButton">
                    <li>
                        <a class="dropdown-item fs-16 py-3 px-3" href="javascript:void(0)" onclick="fozUnfrozenMember({{$member->id}})">
                             <span class="frozenUnfrozenText {{ ($member->status==0) ? 'text-success' :'text-danger' }} " data-id="{{ $member->id }}">{{ ($member->status==0) ? 'Unfrozen' :'Frozen' }}</span>  Member
                        </a>
                    </li>   
                    <li>
                        <a class="dropdown-item fs-16 py-3 px-3" href="{{route('admin.user-delete',$member->id)}}" onclick="return confirm('Are you delete this member')">
                            Delete Member
                        </a>
                    </li>
                </ul>
            </div>
        </td>
        @php
            $ip_record = null;
            $countryName = '';
            $cityName = '';
            $ip = $member->ip_addr;
        
            if (!empty($ip)) {
                try {
                    $ip_record = $ip_reader->city($ip);
                    $countryName = $ip_record->country->name ?? '';
                    $cityName = $ip_record->city->name ?? '';
                } catch (\Exception $e) {
                    $countryName = 'Unknown';
                    $cityName = 'Unknown';
                }
            }
        @endphp
        
        <td>{{ $ip ?? 'N/A' }}</td>
        <td>{{ $countryName }}</td>
        <td>{{ $cityName }}</td>
    </tr>
@endforeach 