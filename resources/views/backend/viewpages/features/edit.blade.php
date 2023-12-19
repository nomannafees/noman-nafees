<form action="{{ isset($edit_data) ? route('features.update',$edit_data->id): route('features.store') }}"
      id="{{ isset($edit_data) ? 'update-from' : 'store-form' }}" method="post">
    @csrf
    @isset($edit_data)
        {{ method_field('PUT') }}
    @endisset
    <div class="modal-body">

     <div class="row">
         <div class="form-group col-md-12">
             <label>Card Title</label>
             <input class="form-control card_title" name="card_title" id="duration-input" placeholder="card title"
                    @isset($edit_data) value="{{ $edit_data->card_title }}" @endisset required="">
             @error('card_title')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-md-12">
             <label>Card Description</label>
             <input class="form-control card_description" name="card_description" id="company-input" placeholder="card description"
                    @isset($edit_data) value="{{ $edit_data->card_description }}" @endisset required="">
             @error('image')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="col-sm-12 col-12">
             <div class="form-group">
                 <label for="inputGroupFile01">Image</label>
                 <div class="input-group">
                     <div class="custom-file">
                         <input type="file" class="custom-file-input" id="inputGroupFile01" accept="image/*"
                                aria-describedby="inputGroupFileAddon01" name="image"onchange="preview()">
                         <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                     </div>
                 </div>
                 @error('image')
                 <span class="text-danger">{{$message}}*</span>
                 @enderror
             </div>
         </div>
         <div class="col-sm-6 col-12 text-center">
             @if(isset($edit_data->image)?$edit_data->image:false)
                 <img style="width: 100px" id="image"
                      src="{{asset('upload/project/'.$edit_data->image)}}"
                      class="img-thumbnail"/>
             @else
                 <img id="image" src="{{asset('frontend/images/default-user.png')}}"
                      style="height: 74px;object-fit: contain;">
             @endif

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
