#include <iostream>
#include <stdlib.h>
#include <string.h>
#include <stdio.h>
using namespace std;

int main () {
   int status;
   char t[1024];
   cout << "Content-type:text/html\r\n\r\n"<<endl;
   char *value = getenv("QUERY_STRING");
   // allowlist -> alt andet afvises
   if (value == NULL || (strcmp(value, "mysqld") != 0 && strcmp(value, "apache") != 0)) {
      cout << "Unknown service" << endl;
      return 1;
   }
   // snprintf -> skriver ikke udover buffer
   snprintf(t, sizeof(t), "ps -eo lstart,cmd | grep %s | grep -v grep | head -n 1 | awk '{ print $1\" \"$3\" \"$2\" \"$5\" \"$4}'", value);
   status = system(t);

   return 0;
}
