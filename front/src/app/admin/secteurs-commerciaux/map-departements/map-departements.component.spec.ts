import { ComponentFixture, TestBed } from '@angular/core/testing';

import { MapDepartementsComponent } from './map-departements.component';

describe('MapDepartementsComponent', () => {
  let component: MapDepartementsComponent;
  let fixture: ComponentFixture<MapDepartementsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [MapDepartementsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(MapDepartementsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
