<?php

namespace luya\userauth\tests\frontend\properties;

use luya\admin\models\Config;
use luya\cms\frontend\events\BeforeRenderEvent;
use luya\testsuite\fixtures\ActiveRecordFixture;
use luya\userauth\frontend\Module;
use luya\userauth\frontend\properties\UserAuthProtection;
use luya\userauth\models\User;
use luya\userauth\tests\UserAuthTestCase;
use yii\base\ExitException;
use yii\web\IdentityInterface;
use yii\web\Response;

class UserAuthProtectionTest extends UserAuthTestCase
{
    public function testMetaMethods()
    {
        $prop = new UserAuthProtection();
        $this->assertNotEmpty($prop->label());
        $this->assertNotEmpty($prop->help());
    }

    public function testGuestIsRedirectedAndRequestEnds()
    {
        $this->prepareApp();

        try {
            $this->triggerBeforeRender(1);
            $this->fail('The request must end, otherwise the protected page is rendered into the redirect.');
        } catch (ExitException $e) {
            $response = $this->app->response;
            $this->assertTrue($response->isSent);
            $this->assertSame(302, $response->statusCode);
            $this->assertSame('https://example.com/login?redir=' . urlencode('https://example.com/intern'), $response->headers->get('Location'));
            $this->assertEmpty($response->data);
            $this->assertEmpty($response->content);
        }
    }

    public function testLoggedInUserSeesThePage()
    {
        $this->prepareApp();
        $this->app->user->setIdentity($this->createMock(IdentityInterface::class));
        $this->triggerBeforeRender(1);

        $this->assertFalse($this->app->response->isSent);
        $this->assertSame(200, $this->app->response->statusCode);
    }

    public function testUnprotectedPageStaysOpen()
    {
        $this->prepareApp();
        $this->triggerBeforeRender(0);

        $this->assertFalse($this->app->response->isSent);
        $this->assertSame(200, $this->app->response->statusCode);
    }

    private function triggerBeforeRender($value)
    {
        $event = new BeforeRenderEvent();
        $event->menu = (object) ['absoluteLink' => 'https://example.com/intern'];

        $prop = new UserAuthProtection();
        $prop->value = $value;
        $prop->trigger(UserAuthProtection::EVENT_BEFORE_RENDER, $event);
    }

    private function prepareApp()
    {
        new ActiveRecordFixture([
            'modelClass' => Config::class,
            'fixtureData' => [
                ['name' => Module::USERAUTH_CONFIG_REDIRECT_NAV_ID, 'value' => 1, 'is_system' => 0],
            ],
        ]);

        $this->app->set('user', ['class' => 'yii\web\User', 'identityClass' => User::class, 'enableSession' => false]);
        $this->app->set('response', new class () extends Response {
            public function send()
            {
                $this->isSent = true;
            }
        });
        $this->app->set('menu', new class () extends \yii\base\Component {
            public function find()
            {
                return $this;
            }

            public function where($condition)
            {
                return $this;
            }

            public function with($with)
            {
                return $this;
            }

            public function one()
            {
                return (object) ['absoluteLink' => 'https://example.com/login'];
            }
        });
    }
}
