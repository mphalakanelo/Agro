<td>
    <form class="form" id="sheetsform" action="{{ route('saveFromGoogleSheets') }}" method="POST">
        @csrf
        {{-- <input type="text" style="float:left;" name = "{{$row}}:{{$col}}" id="{{$row}}:{{$col}}"> --}}

        @for($col = 0; $col < 5; $col++) @if($col==0)
            <?php
                echo "<input type='hidden' name = 'firstname' id='$row:$col' value='$row:$col'> ";
            ?> @elseif($col==1) <?php
                echo "<input type='hidden' name = 'email' id='$row:$col' value='$row:$col'>";
            ?> @elseif($col==2) <?php
                echo "<input type='hidden' name = 'cellnumber' id='$row:$col' value='$row:$col'>";
            ?> @elseif($col==3) <?php
                echo "<input type='hidden' name = 'businessname' id='$row:$col' value='$row:$col'>";
            ?> @elseif($col==4) <?php
                echo "<input type='hidden' name = 'location' id='$row:$col' value='$row:$col'>";
            ?> @endif @endfor <button class="btn btn-primary" type="submit" id="btnsubmit">Save</button>
    </form>
</td>