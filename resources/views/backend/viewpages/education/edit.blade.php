<form action="{{ isset($edit_data) ? route('education.update',$edit_data->id): route('education.store') }}"
      id="{{ isset($edit_data) ? 'update-from' : 'store-form' }}" method="post">
    @csrf
    @isset($edit_data)
        {{ method_field('PUT') }}
    @endisset
    <div class="modal-body">

     <div class="row">
         <div class="form-group col-md-6">
             <label>Institute</label>
             <input class="form-control institute" name="institute" id="institute-input" placeholder="Institute"
                    @isset($edit_data) value="{{ $edit_data->institute }}" @endisset required="">
         </div>
         <div class="form-group col-md-6">
             <label>Year</label>
             <input class="form-control year " name="year" id="year-input" placeholder="Year"
                    @isset($edit_data) value="{{ $edit_data->year }}" @endisset required="">
         </div>
         <div class="form-group col-md-12">
             <label>Degree</label>
             <input class="form-control degree" name="degree" id="degree-input" placeholder="Degree"
                    @isset($edit_data) value="{{ $edit_data->degree }}" @endisset required="">
         </div>
         <div class="form-group col-md-12">
             <label>Description</label>
             <input class="form-control description " name="description" id="year-input" placeholder="Description"
                    @isset($edit_data) value="{{ $edit_data->description }}" @endisset required="">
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
