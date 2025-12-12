<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;

class Tree extends Model
{
    public $timestamps = false;

    protected $dates = [
    	'Date_releve',
    	'Date_plantation'
    ];


    protected $guarded = [];

    #[Scope]
    protected function withinBounds(Builder $query, array $points):void
    {
        $geotext = sprintf(
            '\'POLYGON((%s))\'',
            rtrim(str_repeat('%F %F, ', count($points) + 1), ', ')
        );

        $substitutions = [];
        foreach ($points as $point) {
            $substitutions[] = $point[1];
            $substitutions[] = $point[0];
        }

        // Repeat the first point to close the polygon.
        $substitutions[] = $points[0][1];
        $substitutions[] = $points[0][0];

        $geotext = sprintf($geotext, ...$substitutions);


        $query->whereRaw(
            sprintf('ST_Within(location, ST_GeometryFromText(%s, 4326))', $geotext),
        );
    }
}
