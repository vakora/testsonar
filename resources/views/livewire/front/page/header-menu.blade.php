<div>
    <ul class="list-infor-topbar">
        @if ($hasMenu)
            @foreach ($menuItems as $item)
                <li>
                    <a href="{{ $item->link ?? '#' }}" wire:navigate>
                        <i class="{!! $item->link_class ?? '' !!}"></i>
                        <p>{{ $item->name }}</p>
                    </a>

                    @if ($item->children && $item->children->count() > 0)
                        <ul class="submenu">
                            @foreach ($item->children as $child)
                                <li>
                                    <a href="{{ $child->link ?? '#' }}" wire:navigate>
                                        {!! $child->parameters['class_link'] ?? '' !!}
                                        {{ $child->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach

        @endif
    </ul>
</div>
