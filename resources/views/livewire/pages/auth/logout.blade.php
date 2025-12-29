<div>
    @php
        app(App\Livewire\Actions\Logout::class)();
        return redirect('/');
    @endphp
</div>
