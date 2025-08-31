test:
	composer exec phpunit tests

selenium:
	cd tests-functional/ && java -jar vendor/bin/selenium-server-4.35.0.jar standalone

# You need to run selenium in another window before running this task:
functional:
	cd tests-functional/ && ./vendor/bin/steward run staging firefox
