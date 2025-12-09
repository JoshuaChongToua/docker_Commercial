import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CustomFicheUserAgGridComponent } from './custom-fiche-user-ag-grid.component';

describe('CustomFicheUserAgGridComponent', () => {
  let component: CustomFicheUserAgGridComponent;
  let fixture: ComponentFixture<CustomFicheUserAgGridComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CustomFicheUserAgGridComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CustomFicheUserAgGridComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
