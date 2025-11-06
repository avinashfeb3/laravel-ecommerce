<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class product extends Model
{
	/**
	 * Category relation
	 * Assumes `product_category` stores the categories.id value.
	 */
	public function category()
	{
		return $this->belongsTo(Category::class, 'product_category');
	}
}
