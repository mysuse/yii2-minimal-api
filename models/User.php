<?php

namespace app\models;


use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\web\UnauthorizedHttpException;
use yii\db\Expression;


class User extends ActiveRecord implements IdentityInterface
{
    /**
    * User model
    *
    * @property integer $id
    * @property string $username
    * @property string $password_hash
    * @property string $password_reset_token
    * @property string $verification_token
    * @property string $email
    * @property string $auth_key
    * @property integer $status
    * @property integer $created_at
    * @property integer $updated_at
    * @property string $password write-only password
    * @property int $isbackend
    * @property int $isadmin
    * @property int $status
    */

    const STATUS_DELETED = 0;
    const STATUS_INACTIVE = 9;
    const STATUS_ACTIVE = 10;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

     /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
                [
                        'class' => TimestampBehavior::className(),
                        'createdAtAttribute' => 'created_at',
                        'updatedAtAttribute' => 'updated_at',
                        'value' => new Expression('NOW()'),
                ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['status', 'default', 'value' => self::STATUS_INACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],
            [['isbackend', 'isadmin', 'status',  'created_at', 'updated_at'], 'integer'],
        
 
        ];
    }

      /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }


      /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }
    
    /*
     * Generate JWT Token
     */
    public function generateJWT(){
        
        // configurasi JWT Token
        $secret      = base64_encode(Yii::$app->params['JWT']['secret_key']);
        
        //$secret      = Yii::$app->params['JWT']['secret_key'];
        
        $issuedAt = time();
        $notBefore = $issuedAt;
        $expiredTime = $issuedAt + (3600 * 24 * 15); // Expired dalam 15 hari
        $hostInfo    = Yii::$app->request->hostInfo;
        
    
        $data = [

            'user_id' => $this->id,
            'username' => $this->username,
            'status' => $this->status,                   
            'email'=>$this->email,
        ];

        $token = [
                
                'iat'  => $issuedAt,         // Issued at: waktu saat token digenerate
                'jti'  => $this->id,       // Json Token Id: user id
                'iss'  => $hostInfo,       // Issuer : domain dimana token digenerate/dibuat
                'aud' => $hostInfo,    // audience : domain dimana token bisa digunakan
                'nbf'  => $notBefore,        // Not before : token tidak dapat digunakan sebelum
                'exp'  => $expiredTime,           // Expired time : waktu token expired
                'data' => $data,                 // Data related to the signer user
                 
                
        ];
        
        //$private_key = Yii::$app->params['OPENSSL']['private_key'];
        
        //return JWT::encode($token, $private_key, 'RS256');
        return JWT::encode($token, $secret, Yii::$app->params['JWT']['algorithm']);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
       //throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
         
        $secret = base64_encode(Yii::$app->params['JWT']['secret_key']);
        
        try{
            // decode token
            
             //$jwt = JWT::decode($token, $secret, [Yii::$app->params['JWT']['algorithm']]);
            
            $jwt = JWT::decode($token, new Key($secret, Yii::$app->params['JWT']['algorithm']));
            
              
            // temukan user berdasrkan jti / id user
            
            return static::findOne($jwt->jti);
            
        }catch(\Exception $e){
            
            // throw UnauthorizedHttpException jika token tidak valid
            throw new UnauthorizedHttpException(Yii::t('yii','Invalid or Expired Token'));
            //throw new UnauthorizedHttpException(Yii::t('yii', var_dump($jwt1)));
            
            
        }
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }
   
    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

      /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setEmail($email)
    {
       // $this->pin = Yii::$app->security->generatePasswordHash($pin);
        $this->email = $email;
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Generates new token for email verification
     */
    public function generateEmailVerificationToken()
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }
    

}
