<?php

namespace App;

class Page extends Base
{
    use \App\Trt\Active;
    use \App\Trt\TempID;
    use \App\Trt\Ownable;
    use \App\Trt\Contentable;
    use \App\Trt\Sequenced;
    use \App\Trt\Imageable;
    use \Illuminate\Database\Eloquent\SoftDeletes;
}
