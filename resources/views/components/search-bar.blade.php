<div>
    <form method="GET" action="{{ $action }}" class="mb-3">
        <input type="text"
               name="{{ $name }}"
               value="{{ request($name) }}"
               class="form-control ps-3"
               style="width: 600px;"
               placeholder="{{ $placeholder }}"
               onkeydown="if(event.key === 'Enter'){ this.form.submit(); }">
    </form>
</div>
