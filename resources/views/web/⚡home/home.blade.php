<div>
    <x-choices
        label="test"
        wire:model="assignedRoles"
        {{--        :options="$this->allRoles"--}} ></x-choices>
    <a x-anchor="$refs.button" href="{{route('app.dashboard')}}" wire:navigate >dashboard</a>
</div>
