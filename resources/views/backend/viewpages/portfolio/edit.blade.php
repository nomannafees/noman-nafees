<form action="{{ isset($edit_data) ? route('portfolio.update',$edit_data->id): route('portfolio.store') }}"
      id="{{ isset($edit_data) ? 'update-from' : 'store-form' }}" method="post">
    @csrf
    @isset($edit_data)
        {{ method_field('PUT') }}
    @endisset
    <div class="modal-body">

     <div class="row">
         <div class="form-group col-md-12">
             <label>Category</label>
             <input class="form-control category" name="category" id="category-input" placeholder="category"
                    @isset($edit_data) value="{{ $edit_data->category }}" @endisset required="">
             @error('category')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-md-12">
             <label>Modal id</label>
             <input class="form-control modal_id" name="modal_id" id="category-input" placeholder="modal_id"
                    @isset($edit_data) value="{{ $edit_data->modal_id }}" @endisset required="">
             @error('modal_id')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-md-12">
             <label>Title</label>
             <input class="form-control title" name="title" id="duration-input" placeholder="title"
                    @isset($edit_data) value="{{ $edit_data->title }}" @endisset required="">
             @error('title')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-md-12">
             <label>Title</label>
             <input class="form-control modal_title" name="modal_title" id="duration-input" placeholder="modal_title"
                    @isset($edit_data) value="{{ $edit_data->modal_title }}" @endisset required="">
             @error('modal_title')
             <span class="text-danger">{{$message}}*</span>
             @enderror
         </div>
         <div class="form-group col-md-12">
             <label>Description</label>
             <input class="form-control card_description" name="description" id="company-input" placeholder="description"
                    @isset($edit_data) value="{{ $edit_data->description }}" @endisset required="">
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
                      src="{{asset('upload/portfolio/'.$edit_data->image)}}"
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
