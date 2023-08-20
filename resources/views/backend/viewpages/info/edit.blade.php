<form action="{{ isset($edit_data) ? route('info.update',$edit_data->id): route('info.store') }}"
      id="{{ isset($edit_data) ? 'update-from' : 'store-form' }}" method="post">
    @csrf
    @isset($edit_data)
        {{ method_field('PUT') }}
    @endisset
    <div class="modal-body">

     <div class="row">
         <div class="form-group col-md-6">
             <label>Birthday</label>
             <input class="form-control birthday" name="birthday" id="birthday-input" placeholder="Birthday"
                    @isset($edit_data) value="{{ $edit_data->birthday }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Email</label>
             <input class="form-control email" name="email" id="email-input" placeholder="Email" type="email"
                    @isset($edit_data) value="{{ $edit_data->birthday }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Phone</label>
             <input class="form-control phone phonemasking" name="phone" id="phone-input" placeholder="Phone"
                    @isset($edit_data) value="{{ $edit_data->phone }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Address</label>
             <input class="form-control address " name="address" id="address-input" placeholder="Address"
                    @isset($edit_data) value="{{ $edit_data->address }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Linked In</label>
             <input class="form-control linked_in" name="linked_in" id="linked_in-input" placeholder="linked_in"
                    @isset($edit_data) value="{{ $edit_data->linked_in }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Skype</label>
             <input class="form-control skype" name="skype" id="skype-input" placeholder="skype"
                    @isset($edit_data) value="{{ $edit_data->skype }}" @endisset required="">
         </div>
     </div>
    </div>

    <div style="padding-top:1rem" class="modal-footer modal-footer pb-3">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary"
                onclick="return save_data('{{ isset($edit_data) ? 'update-from' : 'store-form' }}')">Save
        </button>
    </div>
</form>
<div style="display:none; padding: 0px 17px;" class="res"></div>
<script>
    @isset($edit_data)
    // $('label').show();
    @endisset
    $(document).ready(function () {
        $('.select2').select2({
            width: '100%',
        });

    });
</script>
