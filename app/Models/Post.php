<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;


//    protected $articles=[
//        [
//            'title'=>'title1',
//            'content'=>'content1',
//        ],
//        [
//            'title'=>'title2',
//            'content'=>'content2',
//        ],
//        [
//            'title'=>'title3',
//            'content'=>'content3',
//        ]
//    ];
    protected $fillable = ['title', 'content', 'typePartage'];
//    public function  getArticles(){
//        return $this->articles;
    public $timestamps = false;



}
