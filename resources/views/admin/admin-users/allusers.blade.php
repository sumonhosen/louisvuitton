@foreach($users as $key=>$user)
    <tr>
        <td>{{ $key+1 }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email ?? '' }}</td>
        <td>{{ $user->rawPassword ?? '' }}</td>
        <td class="text-center">
            <button 
                class="btn btn-primary btn-sm edit-user-btn" 
                data-id="{{ $user->id }}" 
                data-name="{{ $user->name }}" 
                data-email="{{ $user->email }}" 
                data-password="{{ $user->rawPassword }}"
            >Edit</button>
        </td>
    </tr>
@endforeach 