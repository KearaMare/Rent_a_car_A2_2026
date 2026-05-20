@echo off
del log.txt 2>nul
vendor\bin\phpunit ./test > log.txt
run log.txt
