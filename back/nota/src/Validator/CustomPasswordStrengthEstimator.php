<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraints\PasswordStrength;

class CustomPasswordStrengthEstimator
{
    /**
     * @return PasswordStrength::STRENGTH_*
     */
    public function __invoke(string $password): int
    {
        if($this->minLenght($password) &&
            $this->hasCaractereSpecial($password) &&
            $this->hasMajuscule($password) &&
            $this->hasMinuscule($password) &&
            $this->hasNumber($password))
        {
            return PasswordStrength::STRENGTH_VERY_STRONG;
        }
        else{
            return PasswordStrength::STRENGTH_WEAK;
        }

    }

    public function minLenght($password){
        if(strlen($password < 10)){
            return false;
        }else{
            return true;
        }
    }

    public function hasCaractereSpecial($password){
        if (preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            return true;
        }else{
            return false;
        }
    }

    public function hasMajuscule($password){
        if (preg_match('/[A-Z]/', $password)) {
            return true;
        }else{
            return false;
        }
    }

    public function hasMinuscule($password){
        if (preg_match('/[a-z]/', $password)) {
            return true;
        }else{
            return false;
        }
    }

    public function hasNumber($password){
        if (preg_match('/[0-9]/', $password)) {
            return true;
        }else{
            return false;
        }
    }
}