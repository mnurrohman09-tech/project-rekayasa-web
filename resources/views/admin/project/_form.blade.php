@php
    $isEdit = isset($project);
@endphp

<div class="mb-3">
    <label for="title" class="form-label">Judul Project <span class="text-danger">*</span></label>
    <input type="text" name="title" id="title"
        class="form-control @error('title') is-invalid @enderror"
        value="{{ old('title', $isEdit ? $project->title : '') }}" placeholder="Contoh: Sistem Informasi Akademik">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
    <textarea name="description" id="description" rows="4"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="Jelaskan singkat tentang project ini">{{ old('description', $isEdit ? $project->description : '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="teknologi" class="form-label">Teknologi <span class="text-danger">*</span></label>
    <input type="text" name="teknologi" id="teknologi"
        class="form-control @error('teknologi') is-invalid @enderror"
        value="{{ old('teknologi', $isEdit ? $project->teknologi : '') }}" placeholder="Contoh: Laravel & Bootstrap">
    @error('teknologi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
        <option value="">-- Pilih Status --</option>
        <option value="Selesai" {{ old('status', $isEdit ? $project->status : '') == 'Selesai' ? 'selected' : '' }}>
            Selesai</option>
        <option value="In Progress" {{ old('status', $isEdit ? $project->status : '') == 'In Progress' ? 'selected' : '' }}>
            In Progress</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Gambar Project</label>
    <input type="file" name="image" id="image" accept="image/*"
        class="form-control @error('image') is-invalid @enderror">
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">
        Format jpg, jpeg, png, atau webp. Maksimal 2 MB.
        {{ $isEdit ? 'Biarkan kosong kalau tidak ingin mengganti gambar.' : '' }}
    </div>
</div>

@if ($isEdit && $project->image)
    <div class="mb-3">
        <label class="form-label d-block">Gambar Saat Ini</label>
        <img src="{{ asset('images/' . $project->image) }}" alt="Gambar Project" class="img-fluid rounded border"
            style="max-width: 220px;">
    </div>
@endif
