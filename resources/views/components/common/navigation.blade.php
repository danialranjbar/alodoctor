<ul class="navigation">
    @foreach($navigation as $nav)
        <li><a href="{{$nav['url']}}">{{$nav['title']}}</a> </li>
    @endforeach
</ul>
