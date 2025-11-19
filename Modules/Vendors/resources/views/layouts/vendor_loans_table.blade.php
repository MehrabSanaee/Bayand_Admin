@foreach($vendorLoans as $vendorLoan)
    <tr>
        <td>
            <div class="d-flex align-items-center">
                <div class="flex-grow-1 ms-3"><h6 class="mb-0">{{$vendorLoan->loans->name}}</h6></div>
            </div>
        </td>
        @if($vendorLoan->loans->type === 'VL')
            <td>وام پذیرنده</td>
        @elseif($vendorLoan->loans->type === 'BL')
            <td>وام بانکی</td>
        @elseif($vendorLoan->loans->type === 'CL')
            <td>وام بدون بهره</td>
        @endif
        <td class="text-center"><a href="#"><i class="ti ti-eye f-20"></i></a></td>
        <td class="text-center"><a href="#" id="{{$vendorLoan->loans->id}}" class="removeLoan avtar avtar-xs btn-light-danger"><i
                    class="ti ti-trash f-20"></i> </a></td>
    </tr>
@endforeach