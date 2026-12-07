<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
  	    fn(Request $request)=>$request->is('api/*')||$request->expectsJson()
      	);
  $exceptions->render(function(NotFoundHttpException $e, Request $request){
            return response()->json([
                'status'=>'Error',
                'message'=>'Not found'
            ], 404);
        });
  $exceptions->render(function(AccessDeniedHttpException $e, Request $request){
            return response()->json([
                'status'=>'Error',
                'message'=>'Forbidden access'
            ], 403);
        });
  $exceptions->render(function(AuthorizationException $e, Request $request){
            return response()->json([
                'status'=>'Error',
                'message'=>'Forbidden access'
            ], 403);
        });
  $exceptions->render(function(AuthenticationException $e, Request $request){
            return response()->json([
                'status'=>'Error',
                'message'=>'Unauthorized user'
            ], 401);
        });
  $exceptions->render(function(ValidationException $e, Request $request){
            return response()->json([
                'status'=>'Error',
                'message'=>'Invalid field',
                'errors'=>$e->errors()
            ], 422);
        });
    })->create();
