#include <iostream>
#include <cstring>
using namespace std;
struct Student 
{
 int id;
 char name[50];
 float cgpa;
}s[100];
//Student s[100]; // Static array
int count= 0;
// Function to add a student
void addStudent() 
{
 if (count>= 100) 
 {
 cout << "Student limit reached!\n";
 return;
 }
 cout << "Enter Student ID: ";
 cin >> s[count].id;
 cout << "Enter Student Name: ";
 cin.ignore();
 cin.getline(s[count].name, 50);
 cout << "Enter CGPA: ";
 cin >> s[count].cgpa;
 count++;
}
// Function to display all s
void displayS() 
{
 if (count== 0) 
{
 cout << "No s to display.\n";
 return;
 }
 cout << "\nStudent Records:\n";
 for (int i = 0; i < count; i++) 
 {
 cout << "ID: " << s[i].id
 << ", Name: " << s[i].name
 << ", CGPA: " << s[i].cgpa << "\n";
 }
}
// ====== LINEAR SEARCH ======
void linearSearchByID() 
{
 int number, flag = 0;
 cout << "Enter the ID to search (Linear Search): ";
 cin >> number;
 for (int i = 0; i < count; i++) 
 {
 if (number == s[i].id) 
 {
 cout << "Student Found:\n";
 cout << "ID: " << s[i].id
 << ", Name: " << s[i].name
 << ", CGPA: " << s[i].cgpa << "\n";
 flag = 1;
 break;
 }
 }
 if (flag == 0)
 cout << "Student ID not found.\n";
}
// ====== BINARY SEARCH ======
void binarySearchByID() 
{
 int i, number, lower = 0, middle, higher, flag = 0;
 int a[100]; // Temporary array of IDs
 for (i = 0; i < count; i++)
 a[i] = s[i].id;
 // Sort IDs in ascending order
 for (i = 0; i < count- 1; i++) 
 {
 for (int j = i + 1; j < count; j++) 
 {
 if (a[i] > a[j]) 
 {
 int temp = a[i];
 a[i] = a[j];
 a[j] = temp;
 }
 }
 }
 cout << "Enter the ID to search (Binary Search): ";
 cin >> number;
 higher = count- 1;
 while (lower <= higher) 
 {
 middle = (lower + higher) / 2;
 if (number == a[middle]) 
 {
 // Find student record by ID
 for (i = 0; i < count; i++) 
 {
 if (s[i].id == number) 
 {
 cout << "Student Found:\n";
 cout << "ID: " << s[i].id
 << ", Name: " << s[i].name
 << ", CGPA: " << s[i].cgpa << "\n";
 break;
 }
 }
 flag = 1;
 break;
 }
 if (number < a[middle])
 higher = middle - 1;
 else
 lower = middle + 1;
 }
 if (flag == 0)
 cout << "Student ID not found.\n";
}
// ====== SELECTION SORT BY NAME ======
void selectionSortByName() 
{
 int i, j;
 Student temp;
 for (i = 0; i < count- 1; i++) 
 {
 for (j = i + 1; j < count; j++) 
 {
 if (strcmp(s[i].name, s[j].name) > 0) 
 {
 temp = s[i];
 s[i] = s[j];
 s[j] = temp;
 }
 }
 }
 cout << "\nS sorted by Name (Selection Sort):\n";
 displayS();
}
// ====== BUBBLE SORT BY CGPA ======
void bubbleSortByCGPA(bool ascending = true) 
{
 int i, pass, j;
 Student temp;
 for (pass = 0; pass < count- 1; pass++) 
 {
 for (j = 0; j < count- pass - 1; j++) 
 {
 if ((ascending && s[j].cgpa > s[j + 1].cgpa) ||
 (!ascending && s[j].cgpa < s[j + 1].cgpa)) 
 {
 temp = s[j];
 s[j] = s[j + 1];
 s[j + 1] = temp;
 }
 }
 }
 cout << "\nThe list is sorted\n";
 displayS();
}
// ===== MAIN FUNCTION =====
int main() 
{
 int choice;
 do 
{
 cout << "\n========== Student Database Menu ==========\n";
 cout << "1. Add Student\n";
 cout << "2. Display Students\n";
 cout << "3. Linear Search by ID\n";
 cout << "4. Binary Search by ID\n";
 cout << "5. Bubble Sort by CGPA (Ascending)\n";
 cout << "6. Bubble Sort by CGPA (Descending)\n";
 cout << "7. Selection Sort by Name (A-Z)\n";
 cout << "8. Exit\n";
 cout << "Enter your choice: ";
 cin >> choice;
 switch (choice) 
 {
 case 1: addStudent(); 
 break;
 case 2: displayS();
 break;
 case 3: linearSearchByID(); 
 break;
 case 4: binarySearchByID(); 
 break;
 case 5: bubbleSortByCGPA(true); 
 break;
 case 6: bubbleSortByCGPA(false);
 break;
 case 7: selectionSortByName(); 
 break;
 case 8: cout << "Exiting...\n"; 
 break;
 default: cout << "Invalid choice!\n"; 
 break;
 }
 } while (choice != 8);
 return 0;
