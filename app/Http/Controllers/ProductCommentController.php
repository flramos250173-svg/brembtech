<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductComment;
use Illuminate\Http\Request;

class ProductCommentController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $data = $request->validate([
            'rating' => ['required','integer','min:1','max:5'],
            'comment' => ['required','string','min:2','max:2000'],
        ]);
        // One review per user per product; editing it updates the existing review.
        ProductComment::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $request->user()->id],
            ['rating' => $data['rating'], 'comment' => $data['comment']]
        );
        return back()->with('success', 'Na-save ang rating at comment mo.');
    }

    public function destroy(Request $request, ProductComment $comment)
    {
        abort_unless((int)$comment->user_id === (int)$request->user()->id || $request->user()->role === 'admin', 403);
        $comment->delete();
        return back()->with('success', 'Na-delete ang comment.');
    }
}
