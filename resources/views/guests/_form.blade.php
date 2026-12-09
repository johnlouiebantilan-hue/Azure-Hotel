@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label class="label">Full Name</label>
        <input name="name" value="{{ old('name', $guest->name ?? '') }}" class="input" required>
    </div>
    <div>
        <label class="label">Contact</label>
        <input name="contact" value="{{ old('contact', $guest->contact ?? '') }}" class="input" required>
    </div>
    <div>
        <label class="label">ID Number</label>
        <input name="id_number" value="{{ old('id_number', $guest->id_number ?? '') }}" class="input" required>
    </div>
</div>
<div class="mt-6 flex gap-2">
    <button class="btn">Save</button>
    <a href="{{ route('guests.index') }}" class="btn-ghost">Cancel</a>
</div>