<form action="{{ isset($edit_data) ? route('expertise.update',$edit_data->id): route('expertise.store') }}"
      id="{{ isset($edit_data) ? 'update-from' : 'store-form' }}" method="post">
    @csrf
    @isset($edit_data)
        {{ method_field('PUT') }}
    @endisset
    <div class="modal-body">

     <div class="row">
         <div class="form-group col-md-6">
             <label>Duration</label>
             <input class="form-control duration" name="duration" id="duration-input" placeholder="Duration"
                    @isset($edit_data) value="{{ $edit_data->duration }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Company</label>
             <input class="form-control company" name="company" id="company-input" placeholder="Company"
                    @isset($edit_data) value="{{ $edit_data->company }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Description</label>
             <input class="form-control description " name="description" id="description-input" placeholder="Description"
                    @isset($edit_data) value="{{ $edit_data->description }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Seat</label>
             <input class="form-control seat " name="seat" id="seat-input" placeholder="Seat"
                    @isset($edit_data) value="{{ $edit_data->seat }}" @endisset required="">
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
