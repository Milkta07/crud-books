<div>
    <form wire:submit='save' class="space-y-4 max-w-2xl p-4 bg-surface-alt dark:bg-surface-dark-alt rounded-lg shadow-md">
       
        <x-form.input wire:model="form.title" label="Título" title="form.title" placeholder="Ingresa el título del libro" />
        
        <x-form.input wire:model="form.author" label="Autor" title="form.author" placeholder="Ingresa el nombre del autor" />
        
        <x-form.input wire:model="form.isbn" label="ISBN" title="form.isbn" placeholder="Ingresa el ISBN del libro" />
        
        <x-form.input wire:model="form.publication_year" label="Año" title="form.publication_year" placeholder="Ingresa el año de publicación" />

        <div class="relative flex w-full max-w-xs flex-col gap-1 text-on-surface dark:text-on-surface-dark">
            <label for="genre" class="w-fit pl-0.5 text-sm">Género</label>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="absolute pointer-events-none right-4 top-8 size-5">
                <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
            </svg>
            <select wire:model="form.genre" id="genre" name="form.genre" autocomplete="genre" class="w-full appearance-none rounded-radius border border-outline bg-surface-alt px-4 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark">
                <option selected>Selecciona el género</option>
                <option value="Novela">Novela</option>
                <option value="Ciencia Ficción">Ciencia Ficción</option>
                <option value="Terror">Terror</option>
                <option value="Romance">Romance</option>
                <option value="Misterio">Misterio</option>
                <option value="Biografía">Biografía</option>
                <option value="Cuento">Cuento</option>
                <option value="Teatro / Drama">Teatro / Drama</option>
                <option value="Distopía">Distopía</option>
                <option value="Suspenso / Thriller">Suspenso / Thriller</option>
                <option value="Aventura">Aventura</option>
                <option value="Literatura juvenil">Literatura juvenil</option>
                <option value="Literatura infantil">Literatura infantil</option>
                <option value="Novela histórica">Novela histórica</option>
                <option value="Historia">Historia</option>
                <option value="Ciencias">Ciencias</option>
                <option value="Tecnología">Tecnología</option>
                <option value="Política">Política</option>
                <option value="Sociología">Sociología</option>
                <option value="Economía">Economía</option>
                <option value="Religión / Espiritualidad">Religión / Espiritualidad</option>
                <option value="Cómic / Novela gráfica">Cómic / Novela gráfica</option>
                <option value="Arte">Arte</option>
                <option value="Música">Música</option>
                <option value="Cocina / Gastronomía">Cocina / Gastronomía</option>
                <option value="Derecho">Derecho</option>
                <option value="Salud">Salud</option>
                <option value="Deporte">Deporte</option>
            </select>
        </div>

        <div class="flex w-full max-w-md flex-col gap-1 text-on-surface dark:text-on-surface-dark">
            <label for="description" class="w-fit pl-0.5 text-sm">Descripción</label>
            <textarea wire:model="form.description" id="description" class="w-full rounded-radius border border-outline bg-surface-alt px-2.5 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark" rows="3" placeholder="Ingresa la descripción del libro"></textarea>
        </div>
        
        <x-form.input wire:model="form.stock" label="Stock" title="form.stock" placeholder="Ingresa el stock del libro" />
        
        <button type="submit" class="whitespace-nowrap rounded-radius bg-secondary border border-secondary px-4 py-2 text-sm font-medium tracking-wide text-on-secondary transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-secondary-dark dark:border-secondary-dark dark:text-on-secondary-dark dark:focus-visible:outline-secondary-dark">
            {{request()->routeIs('books.create') ? 'Crear registro' : 'Actualizar registro'}}
        </button>
    </form>
</div>
