module Test.Main where

import Prelude

import Control.Monad.ST as ST
import Control.Monad.ST.Global as STGlobal
import Control.Monad.ST.Ref as STRef
import Effect (Effect)
import Test.Assert (assertEqual)

sumOfSquares :: Int -> Int
sumOfSquares limit = ST.run do
  total <- STRef.new 0
  let
    loop 0 = STRef.read total
    loop n = do
      _ <- STRef.modify (_ + (n * n)) total
      loop (n - 1)
  loop limit

whileSum :: Int -> Int
whileSum limit = ST.run do
  i <- STRef.new 1
  acc <- STRef.new 0
  ST.while ((_ <= limit) <$> STRef.read i) do
    v <- STRef.read i
    _ <- STRef.modify (_ + v) acc
    _ <- STRef.modify (_ + 1) i
    pure unit
  STRef.read acc

forSum :: Int -> Int
forSum limit = ST.run do
  acc <- STRef.new 0
  ST.for 1 (limit + 1) \n -> do
    _ <- STRef.modify (_ + n) acc
    pure unit
  STRef.read acc

foreachSum :: Array Int -> Int
foreachSum xs = ST.run do
  acc <- STRef.new 0
  ST.foreach xs \x -> do
    _ <- STRef.modify (_ + x) acc
    pure unit
  STRef.read acc

main :: Effect Unit
main = do
  assertEqual { actual: sumOfSquares 100, expected: 338350 }
  assertEqual { actual: whileSum 10, expected: 55 }
  assertEqual { actual: forSum 10, expected: 55 }
  assertEqual { actual: foreachSum [ 1, 2, 3, 4, 5 ], expected: 15 }
  assertEqual { actual: foreachSum [], expected: 0 }

  let
    refTest = ST.run do
      r <- STRef.new 10
      v0 <- STRef.read r
      v1 <- STRef.write 20 r
      v2 <- STRef.modify (_ + 5) r
      v3 <- STRef.modify' (\s -> { state: s * 2, value: s + 1 }) r
      v4 <- STRef.read r
      pure [ v0, v1, v2, v3, v4 ]
  assertEqual { actual: refTest, expected: [ 10, 20, 25, 26, 50 ] }

  globalRef <- STGlobal.toEffect (STRef.new "init")
  _ <- STGlobal.toEffect (STRef.write "updated" globalRef)
  globalVal <- STGlobal.toEffect (STRef.read globalRef)
  assertEqual { actual: globalVal, expected: "updated" }
