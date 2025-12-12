<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tree;
use App\Http\Resources\TreeResource;
use App\Http\Resources\TreeResourceCollection;


class TreeApi extends Controller
{



    public function trees(Request $request) {
        if(!$request->has('bounds')) {
            abort(400, __('A bounds parameter is required.'));
        }

        $bounds = json_decode($request->get('bounds'));

        if( isset($bounds->north) ) {

            $points = [
                [$bounds->west, $bounds->north],
                [$bounds->east, $bounds->north],
                [$bounds->east, $bounds->south],
                [$bounds->west, $bounds->south],
            ];

        } else {
            // [lng,lat]
            $southwest = $bounds[0];
            $northeast = $bounds[1];

            $points = [
                [$northeast[0], $southwest[1]],
                [$northeast[0], $northeast[1]],
                [$southwest[0], $northeast[1]],
                [$southwest[0], $southwest[1]],
            ];
        }

        $trees = Tree::withinBounds($points)->get();


        return new TreeResourceCollection($trees);

    }

}
