 @foreach ($items as $item)
     @php
         $checkbox_id = $accordion_id . '-' . $item['value'];
         $checkbox_name = $type . '[]';

         $selected = old($type, $selected ?? []);
     @endphp

     <div class="input__group">
         <input type="checkbox" name="{{ $checkbox_name }}" id="{{ $checkbox_id }}" value="{{ $item['value'] }}"
             @checked(in_array($item['value'], $selected))>
         <label for="{{ $checkbox_id }}">{{ $item['name'] }}</label>
     </div>
 @endforeach
