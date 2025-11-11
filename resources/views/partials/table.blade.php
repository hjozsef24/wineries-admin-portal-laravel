<div class="table__wrapper">
    @if (!empty($title))
        <h6>{{ $title }}</h6>
    @endif
    
    <table>
        <thead>
            <tr>
                @foreach ($headers as $key => $header)
                    <th>
                        @if (!empty($header['sortable']))
                            @php
                                $currentSort = $sort === $key;
                                $dir = $currentSort && $direction === 'asc' ? 'desc' : 'asc';
                                $arrow = '';
                                if ($currentSort) {
                                    $arrow = $direction === 'asc' ? ' ↑' : ' ↓';
                                }
                                $url = request()->fullUrlWithQuery(['sort' => $key, 'direction' => $dir]);
                            @endphp
                            <a href="{{ $url }}">{{ $header['label'] }}{{ $arrow }}</a>
                        @else
                            {{ $header['label'] }}
                        @endif
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    @foreach (array_keys($headers) as $key)
                        <td class="{{ $key === 'actions' && isset($row['actions']) ? 'actions' : '' }}">
                            @if ($key === 'actions' && isset($row['actions']) && is_array($row['actions']))
                                @foreach ($row['actions'] as $action)
                                    <a href="{{ $action['url'] }}" class="{{ $action['class'] ?? '' }}"
                                        @isset($action['data-id']) data-id="{{ $action['data-id'] }}" @endisset
                                        @isset($action['data-title']) data-title="{{ $action['data-title'] }}" @endisset>
                                        <img src="{{ $action['icon'] }}" alt="{{ $action['alt'] ?? '' }}">
                                        {{ $action['title'] ?? '' }}
                                    </a>
                                @endforeach
                            @else
                                {!! $row[$key] ?? '' !!}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
