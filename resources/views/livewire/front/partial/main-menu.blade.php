<ul class="clearfix navigation">
    @foreach ($mainMenu->items->where('parent_id', null) as $item)
        <li
            class="{{ $item->children->count() ? 'dropdown2' : '' }} {{ request()->url() == $item->link ? 'current' : '' }}">
            <a href="{{ $item->link }}">{{ $item->name }}</a>

            @if ($item->children->count())
                <ul>
                    @foreach ($item->children as $child)
                        <li><a href="{{ $child->link }}">{{ $child->name }}</a></li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
