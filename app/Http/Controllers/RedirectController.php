<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Khessels\Cms\Controllers\ContentController;

class RedirectController extends ContentController
{
    public function page(Request $request, $page)
    {
        // $package = Package::where( 'url', $page)->first();
        // if( ! empty( $package) && ! empty( $package->url)){
        //     return redirect( '/package/' . $package->id . '/details' );
        // }
        // $product = Product::where( 'url', $page)->first();
        // if( ! empty( $product) && ! empty( $product->url)){
        //     return redirect( '/product/' . $package->id . '/details' );
        // }
        // $hotel = Hotel::where( 'url', $page)->first();
        // if( ! empty( $hotel) && ! empty( $hotel->url)){
        //     return redirect( '/hotel/' . $hotel->id . '/details');
        // }
        // $transportation = TransportationCompany::where( 'url', $page)->first();
        // if( ! empty( $transportation) && ! empty( $transportation->url)){
        //     return redirect( '/transportation/' . $transportation->id . '/details');
        // }
        // $attraction = Attraction::where( 'url', $page)->first();
        // if( ! empty( $attraction) && ! empty( $attraction->url)){
        //     return redirect( '/attraction/' . $attraction->id . '/details');
        // }
        return parent::getPageFromCMS($request, $page);
    }
}
