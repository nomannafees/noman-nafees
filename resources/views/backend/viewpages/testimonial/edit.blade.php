<form action="{{ isset($edit_data) ? route('testimonial.update',$edit_data->id): route('testimonial.store') }}"
      id="{{ isset($edit_data) ? 'update-from' : 'store-form' }}" method="post">
    @csrf
    @isset($edit_data)
        {{ method_field('PUT') }}
    @endisset
    <div class="modal-body">

     <div class="row">
         <div class="form-group col-12 col-md-6">
             <label>client_name</label>
             <input class="form-control client_name" name="client_name" id="duration-input" placeholder="client_name"
                    @isset($edit_data) value="{{ $edit_data->client_name }}" @endisset required="">
             @error('client_name')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-12 col-md-6">
             <label>client_post</label>
             <input class="form-control client_post" name="client_post" id="company-input" placeholder="client_post"
                    @isset($edit_data) value="{{ $edit_data->client_post }}" @endisset required="">
             @error('client_post')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-12 col-md-6">
             <label>work</label>
             <input class="form-control work" name="work" id="duration-input" placeholder="work"
                    @isset($edit_data) value="{{ $edit_data->work }}" @endisset required="">
             @error('client_name')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-12 col-md-6">
             <label>platform</label>
             <input class="form-control platform" name="platform" id="company-input" placeholder="platform"
                    @isset($edit_data) value="{{ $edit_data->platform }}" @endisset required="">
             @error('platform')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-12 col-md-6">
             <label>duration</label>
             <input class="form-control duration" name="duration" id="company-input" placeholder="client_post"
                    @isset($edit_data) value="{{ $edit_data->duration }}" @endisset required="">
             @error('duration')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-12 col-md-6">
             <label>rating</label>
             <input class="form-control rating" name="rating" id="duration-input" placeholder="rating"
                    @isset($edit_data) value="{{ $edit_data->work }}" @endisset required="">
             @error('rating')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-12 col-md-12">
             <label>Description</label>
             <input class="form-control sub_title" name="sub_title" id="company-input" placeholder="sub_title"
                    @isset($edit_data) value="{{ $edit_data->platform }}" @endisset required="">
             @error('sub_title')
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
                      src="{{asset('upload/testimonial/'.$edit_data->image)}}"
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
