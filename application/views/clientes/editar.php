<h1 class="h3 mb-3">Editar cliente</h1>

<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

<?= form_open('clientes/editar/' . $cliente->id) ?>

<div class="mb-3">
    <?= form_label('Nombre', 'nombre', ['class' => 'form-label']) ?>

    <?= form_input([
        'name' => 'nombre',
        'id' => 'nombre',
        'value' => set_value('nombre', $cliente->nombre),
        'class' => 'form-control',
        'maxlength' => '100',
        'required' => true
    ]) ?>
</div>

<div class="mb-3">
    <?= form_label('Teléfono', 'telefono', ['class' => 'form-label']) ?>

    <?= form_input([
        'name' => 'telefono',
        'id' => 'telefono',
        'value' => set_value('telefono', $cliente->telefono),
        'class' => 'form-control',
        'maxlength' => '20',
        'required' => true
    ]) ?>
</div>

<div class="mb-3">
    <?= form_label('Dirección', 'direccion', ['class' => 'form-label']) ?>

    <?= form_textarea([
        'name' => 'direccion',
        'id' => 'direccion',
        'value' => set_value('direccion', $cliente->direccion),
        'class' => 'form-control',
        'maxlength' => '200',
        'rows' => '3',
        'required' => true
    ]) ?>
</div>

<div class="mb-3">
    <?= form_label('Email', 'email', ['class' => 'form-label']) ?>

    <?= form_input([
        'type' => 'email',
        'name' => 'email',
        'id' => 'email',
        'value' => set_value('email', $cliente->email),
        'class' => 'form-control',
        'maxlength' => '100',
        'required' => true
    ]) ?>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        Actualizar cliente
    </button>

    <a href="<?= base_url('clientes') ?>" class="btn btn-secondary">
        Cancelar
    </a>
</div>

</form>