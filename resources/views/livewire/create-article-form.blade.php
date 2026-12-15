<form class="form-panel p-4 p-md-5 my-4" wire:submit="save">
    @if (session()->has('success'))
        <div class="alert alert-success text-center rounded-3 border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">{{ __('ui.title') }}</label>
        <input type="text"
               id="title"
               wire:model.blur="title"
               class="form-control @error('title') is-invalid @enderror">
        @error('title')
            <p class="fst-italic text-danger small mt-1 mb-0">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">{{ __('ui.description') }}</label>
        <textarea id="description"
                  rows="4"
                  wire:model.blur="description"
                  class="form-control @error('description') is-invalid @enderror"></textarea>
        @error('description')
            <p class="fst-italic text-danger small mt-1 mb-0">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">{{ __('ui.price') }}</label>
        <input type="number"
               step="0.01"
               id="price"
               wire:model.blur="price"
               class="form-control @error('price') is-invalid @enderror">
        @error('price')
            <p class="fst-italic text-danger small mt-1 mb-0">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">{{ __('ui.category') }}</label>
        <select id="category"
                wire:model="category"
                class="form-select @error('category') is-invalid @enderror">
            <option value="" selected disabled>{{ __('ui.selectCategory') }}</option>
            @foreach ($categories as $categoryItem)
                <option value="{{ $categoryItem->id }}">{{ __("ui.$categoryItem->name") }}</option>
            @endforeach
        </select>
        @error('category')
            <p class="fst-italic text-danger small mt-1 mb-0">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <input type="file"
               wire:model.live="temporary_images"
               multiple
               class="form-control @error('temporary_images') is-invalid @enderror @error('temporary_images.*') is-invalid @enderror">
        @error('temporary_images')
            <p class="fst-italic text-danger small mt-1 mb-0">{{ $message }}</p>
        @enderror
        @error('temporary_images.*')
            <p class="fst-italic text-danger small mt-1 mb-0">{{ $message }}</p>
        @enderror
    </div>

    @if (!empty($images))
        <div class="row mb-3">
            <div class="col-12">
                <p class="form-label">{{ __('ui.photo_preview') }}:</p>
                <div class="row g-3 p-3 rounded-4" style="background-color: #F7F2ED; border: 1px solid #DECBB8;">
                    @foreach ($images as $key => $image)
                        <div class="col-6 col-sm-4 d-flex flex-column align-items-center">
                            <div class="img-preview mx-auto shadow-sm rounded-3"
                                 style="background-image: url({{ $image->temporaryUrl() }});">
                            </div>
                            <button type="button"
                                    class="btn btn-sm btn-danger mt-2 px-3"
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
        <button type="submit" class="btn btn-brown px-4 py-2 fw-semibold">
            {{ __('ui.publish') }}
        </button>
    </div>
</form>