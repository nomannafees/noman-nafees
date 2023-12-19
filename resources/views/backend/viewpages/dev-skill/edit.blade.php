<form action="{{ isset($edit_data) ? route('dev-skill.update',$edit_data->id): route('dev-skill.store') }}"
      id="{{ isset($edit_data) ? 'update-from' : 'store-form' }}" method="post">
    @csrf
    @isset($edit_data)
        {{ method_field('PUT') }}
    @endisset
    <div class="modal-body">

        <div class="row">
            <div class="form-group col-md-6">
                <label>Skill</label>
                <input class="form-control name" name="name" id="name-input" placeholder="Skill"
                       @isset($edit_data) value="{{ $edit_data->name }}" @endisset required="">
            </div>
            <div class="form-group col-md-6">
                <label>Order</label>
                <input class="form-control percent" name="percent" id="percent-input" placeholder="Order"
                       @isset($edit_data) value="{{ $edit_data->percent }}" @endisset required="">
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
        $(".name").keyup(function () {
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');
            $(".slug").val(Text);
        });

    });
</script>
