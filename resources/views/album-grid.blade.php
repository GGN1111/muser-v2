<div class="card-grid" data-rise>
    @foreach ($albums as $album)
        <x-cover-card :item="$album" :href="'/albums/'.$album->id" :score="$album->reviews_avg_rating" :note="$album->release_year"
            :rate="($rate ?? false) ? '/albums/'.$album->id.'#review' : null"/>
    @endforeach
</div>
