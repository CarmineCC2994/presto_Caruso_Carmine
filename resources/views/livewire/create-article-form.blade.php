<form class="bg-body-tertiary shadow rounded p-5 my-4" wire:submit="save">
    @if (session()->has('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">{{ __('ui.title') }}</label>
        <input type="text"
               id="title"
               wire:model.blur="title"
               class="form-control shadow @error('title') is-invalid @enderror">
        @error('title')
            <p class="fst-italic text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">{{ __('ui.description') }}</label>
        <textarea id="description"
                  rows="4"
                  wire:model.blur="description"
                  class="form-control shadow @error('description') is-invalid @enderror"></textarea>
        @error('description')
            <p class="fst-italic text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">{{ __('ui.price') }}</label>
        <input type="number"
               step="0.01"
               id="price"
               wire:model.blur="price"
               class="form-control shadow @error('price') is-invalid @enderror">
        @error('price')
            <p class="fst-italic text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">{{ __('ui.category') }}</label>
        <select id="category"
                wire:model="category"
                class="form-select shadow @error('category') is-invalid @enderror">
            <option value="" selected disabled>{{ __('ui.select_category') }}</option>
            @foreach ($categories as $categoryItem)
                <option value="{{ $categoryItem->id }}">{{ __("ui.$categoryItem->name") }}</option>
            @endforeach
        </select>
        @error('category')
            <p class="fst-italic text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <input type="file"
               wire:model.live="temporary_images"
               multiple
               class="form-control shadow @error('temporary_images') is-invalid @enderror @error('temporary_images.*') is-invalid @enderror">
        @error('temporary_images')
            <p class="fst-italic text-danger">{{ $message }}</p>
        @enderror
        @error('temporary_images.*')
            <p class="fst-italic text-danger">{{ $message }}</p>
        @enderror
    </div>

    @if (!empty($images))
        <div class="row">
            <div class="col-12">
                <p>{{ __('ui.photo_preview') }}:</p>
                <div class="row border border-4 border-success rounded shadow py-4">
                    @foreach ($images as $key => $image)
                        <div class="col d-flex flex-column align-items-center my-3">
                            <div class="img-preview mx-auto shadow rounded"
                                 style="background-image: url({{ $image->temporaryUrl() }});">
                            </div>
                            <button type="button"
                                    class="btn mt-5 btn-danger"
                                    wire:click="removeImage({{ $key }})">
                                X
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="d-flex justify-content-center mt-4">
        <button type="submit" class="btn btn-primary px-4">
            {{ __('ui.publish') }}
        </button>
    </div>
</form>