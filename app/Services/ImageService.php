<?php

namespace App\Services;
use Exception;
use Storage;

class ImageService{

    public static function removeFileFromCloudStorage(string $path): bool
    {

        if(Storage::disk('s3')->exists($path)){
            $deleteOnS3 = Storage::disk('s3')->delete($path);
            return true;
        }else{
            return false;
        }

    }
}
