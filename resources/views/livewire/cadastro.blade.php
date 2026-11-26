<div>
    <h2>Cadastro</h2>
    <div class="card shadow">
        <form class="row g-3" wire:model='save'>
            <div class="col-12">
                <label for="inputAddress" class="form-label">Nome</label>
                <input type="text" class="form-control" wire:model='nome'>
            </div>
            <div class="md:col-6">
                <label for="inputEmail4" class="form-label">Email</label>
                <input type="email" class="form-control" id="inputEmail4" wire:model='email'>
            </div>
            <div class="md:col-6">
                <label for="inputPassword4" class="form-label">Password</label>
                <input type="password" class="form-control" id="inputPassword4" wire:model='senha'>
            </div>
            <div class="col-12">
                <button type="submit" class="btn-solid theme-primary">Cadastrar</button>
            </div>
        </form>
    </div>
</div>
